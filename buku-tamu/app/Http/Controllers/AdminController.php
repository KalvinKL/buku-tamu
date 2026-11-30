<?php

namespace App\Http\Controllers;

use App\Models\GuestVisit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function loginForm(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::transliterate(Str::lower($credentials['username']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors(['username' => 'Terlalu banyak percobaan. Coba lagi satu menit lagi.'])
                ->onlyInput('username');
        }

        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors(['username' => 'Username atau password tidak sesuai.'])
                ->onlyInput('username');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard(Request $request): View
    {
        $period = $request->validate([
            'period' => ['sometimes', 'in:daily,weekly,monthly'],
        ])['period'] ?? 'weekly';
        $weekdays = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $chartItems = match ($period) {
            'daily' => collect(range(0, 5))->map(function (int $block): array {
                $start = today()->addHours($block * 4);
                $end = $start->copy()->addHours(4);

                return [
                    'label' => $start->format('H:i').'–'.$end->format('H:i'),
                    'count' => GuestVisit::where('created_at', '>=', $start)->where('created_at', '<', $end)->count(),
                ];
            }),
            'monthly' => collect(range(0, 11))->map(function (int $monthsAgo) use ($months): array {
                $start = now()->startOfMonth()->subMonths(11 - $monthsAgo);
                $end = $start->copy()->addMonth();

                return [
                    'label' => $months[$start->month - 1],
                    'count' => GuestVisit::where('created_at', '>=', $start)->where('created_at', '<', $end)->count(),
                ];
            }),
            default => collect(range(6, 0))->map(function (int $daysAgo) use ($weekdays): array {
                $start = today()->subDays($daysAgo);
                $end = $start->copy()->addDay();

                return [
                    'label' => $weekdays[$start->dayOfWeek],
                    'count' => GuestVisit::where('created_at', '>=', $start)->where('created_at', '<', $end)->count(),
                ];
            }),
        };

        return view('admin.dashboard', [
            'total' => GuestVisit::count(),
            'today' => GuestVisit::whereDate('created_at', today())->count(),
            'thisMonth' => GuestVisit::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'recentVisits' => GuestVisit::latest()->limit(8)->get(),
            'period' => $period,
            'chartItems' => $chartItems,
            'chartTitle' => match ($period) {
                'daily' => 'Aktivitas hari ini · per 4 jam',
                'monthly' => 'Aktivitas 12 bulan terakhir',
                default => 'Aktivitas 7 hari terakhir',
            },
            'chartDescription' => match ($period) {
                'daily' => 'Jumlah kunjungan hari ini dalam enam rentang waktu.',
                'monthly' => 'Jumlah kunjungan tiap bulan selama setahun terakhir.',
                default => 'Jumlah kunjungan harian selama tujuh hari terakhir.',
            },
            'chartMaximum' => max(1, (int) $chartItems->max('count')),
        ]);
    }

    public function visits(Request $request): View
    {
        $filters = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:160'],
            'date' => ['nullable', 'date'],
        ]);
        $visits = GuestVisit::query()
            ->when($filters['name'] ?? null, fn (Builder $query, string $name) => $query->where('name', 'like', '%'.$name.'%'))
            ->when($filters['organization'] ?? null, fn (Builder $query, string $organization) => $query->where('organization', $organization))
            ->when($filters['date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', $date))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.visits.index', [
            'visits' => $visits,
            'organizations' => GuestVisit::query()->select('organization')->distinct()->orderBy('organization')->pluck('organization'),
        ]);
    }

    public function createVisit(): View
    {
        return view('admin.visits.form', [
            'visit' => new GuestVisit,
            'heading' => 'Tambah kunjungan',
        ]);
    }

    public function storeVisit(Request $request): RedirectResponse
    {
        GuestVisit::create($this->validatedVisit($request));

        return redirect()->route('admin.visits.index')->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function showVisit(GuestVisit $visit): View
    {
        return view('admin.visits.show', compact('visit'));
    }

    public function editVisit(GuestVisit $visit): View
    {
        return view('admin.visits.form', [
            'visit' => $visit,
            'heading' => 'Edit kunjungan',
        ]);
    }

    public function updateVisit(Request $request, GuestVisit $visit): RedirectResponse
    {
        $visit->update($this->validatedVisit($request));

        return redirect()->route('admin.visits.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function deleteVisit(GuestVisit $visit): RedirectResponse
    {
        $visit->delete();

        return redirect()->route('admin.visits.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }

    public function reports(Request $request): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return view('admin.reports', [
            'filters' => $filters,
            'total' => $this->reportQuery($filters)->count(),
            'visits' => $this->reportQuery($filters)->latest()->paginate(12)->withQueryString(),
        ]);
    }

    public function export(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $visits = $this->reportQuery($filters)->latest()->get();

        return response()->streamDownload(function () use ($visits): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Nama', 'Instansi', 'Keperluan', 'Pesan', 'Tanggal kunjungan'], ';');

            foreach ($visits as $visit) {
                $values = [
                    $visit->name,
                    $visit->organization,
                    $visit->purpose,
                    $visit->message,
                    $visit->created_at->format('Y-m-d H:i:s'),
                ];

                fputcsv($output, array_map(
                    fn (?string $value): string => preg_match('/^\s*[=+\-@]/u', (string) $value) ? "'".$value : (string) $value,
                    $values,
                ), ';');
            }

            fclose($output);
        }, 'laporan-buku-tamu.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{name: string, organization: string, purpose: string, message: ?string}
     */
    private function validatedVisit(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organization' => ['required', 'string', 'max:160'],
            'purpose' => ['required', 'string', 'max:180'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * @param  array{from?: string, to?: string}  $filters
     * @return Builder<GuestVisit>
     */
    private function reportQuery(array $filters): Builder
    {
        return GuestVisit::query()
            ->when($filters['from'] ?? null, fn (Builder $query, string $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn (Builder $query, string $to) => $query->whereDate('created_at', '<=', $to));
    }
}

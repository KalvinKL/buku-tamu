<?php

namespace App\Http\Controllers;

use App\Models\GuestVisit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestbookController extends Controller
{
    public function index(): View
    {
        return view('guestbook.index', [
            'visits' => GuestVisit::latest()->limit(10)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organization' => ['required', 'string', 'max:160'],
            'purpose' => ['required', 'string', 'max:180'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        GuestVisit::create($validated);

        return redirect()
            ->route('guestbook.index')
            ->with('success', 'Terima kasih, kunjungan Anda berhasil dicatat.');
    }
}

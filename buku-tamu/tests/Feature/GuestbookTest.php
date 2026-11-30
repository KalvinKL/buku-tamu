<?php

namespace Tests\Feature;

use App\Models\GuestVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_submit_a_guestbook_entry_and_see_it_on_the_public_page(): void
    {
        $this->travelTo(now()->startOfDay());

        $this->post(route('guestbook.store'), [
            'name' => 'Ayu Pratama',
            'organization' => 'Orang tua siswa',
            'purpose' => 'Konsultasi',
            'message' => 'Terima kasih atas sambutannya.',
            'created_at' => now()->subYear()->toDateTimeString(),
        ])->assertRedirect(route('guestbook.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('guest_visits', [
            'name' => 'Ayu Pratama',
            'organization' => 'Orang tua siswa',
            'purpose' => 'Konsultasi',
            'message' => 'Terima kasih atas sambutannya.',
            'created_at' => now()->toDateTimeString(),
        ]);

        $this->get(route('guestbook.index'))
            ->assertOk()
            ->assertSee('Ayu Pratama')
            ->assertSee('Terima kasih atas sambutannya.');
    }

    public function test_required_guestbook_fields_are_validated(): void
    {
        $this->from(route('guestbook.index'))
            ->post(route('guestbook.store'), [
                'name' => '',
                'organization' => '',
                'purpose' => '',
            ])
            ->assertRedirect(route('guestbook.index'))
            ->assertSessionHasErrors(['name', 'organization', 'purpose']);

        $this->assertDatabaseCount('guest_visits', 0);
    }

    public function test_invalid_admin_credentials_do_not_authenticate(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => 'a-strong-password',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'username' => 'admin',
                'password' => 'wrong-password',
            ])->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_dashboard_analytics_can_switch_between_daily_weekly_and_monthly(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->travelTo(now()->startOfDay()->addHours(10));

        foreach ([
            ['Hari ini', now()->copy()->setTime(2, 0)],
            ['Kemarin', now()->copy()->subDay()->setTime(12, 0)],
            ['Bulan lalu', now()->copy()->subMonth()->startOfMonth()->addHours(2)],
        ] as [$name, $createdAt]) {
            $visit = GuestVisit::create([
                'name' => $name,
                'organization' => 'Sekolah',
                'purpose' => 'Kunjungan',
            ]);
            $visit->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        $this->get(route('admin.dashboard', ['period' => 'daily']))
            ->assertOk()
            ->assertSee('Aktivitas hari ini')
            ->assertSee('Harian')
            ->assertViewHas('chartItems', fn ($items) => $items->count() === 6 && $items[0]['count'] === 1);

        $this->get(route('admin.dashboard', ['period' => 'weekly']))
            ->assertOk()
            ->assertSee('Aktivitas 7 hari terakhir')
            ->assertSee('Mingguan')
            ->assertViewHas('chartItems', fn ($items) => $items->count() === 7 && $items->last()['count'] === 1);

        $this->get(route('admin.dashboard', ['period' => 'monthly']))
            ->assertOk()
            ->assertSee('Aktivitas 12 bulan terakhir')
            ->assertSee('Bulanan')
            ->assertViewHas('chartItems', fn ($items) => $items->count() === 12 && $items->last()['count'] === 2);

        $this->getJson(route('admin.dashboard', ['period' => 'yearly']))->assertUnprocessable();
    }

    public function test_admin_login_is_required_and_an_authenticated_admin_can_manage_visits(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $admin = User::factory()->create([
            'username' => 'admin',
            'password' => 'a-strong-password',
        ]);

        $this->post(route('admin.login.store'), [
            'username' => 'admin',
            'password' => 'a-strong-password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Aktivitas 7 hari terakhir');
        $this->get(route('guestbook.index'))
            ->assertOk()
            ->assertSee('Kembali ke dashboard')
            ->assertSee(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.visits.create'))->assertOk()->assertSee('Tambah kunjungan');

        $visit = GuestVisit::create([
            'name' => 'Budi Santoso',
            'organization' => 'Dinas Pendidikan',
            'purpose' => 'Koordinasi',
            'message' => 'Mohon hubungi kembali.',
        ]);

        $this->get(route('admin.visits.index', ['name' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso');
        $this->get(route('admin.reports', ['from' => today()->toDateString(), 'to' => today()->toDateString()]))
            ->assertOk()
            ->assertSee('1')
            ->assertSee('Budi Santoso');

        $csv = $this->get(route('admin.reports.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertStreamed();
        $this->assertStringContainsString('Budi Santoso', $csv->streamedContent());

        $this->post(route('admin.visits.store'), [
            'name' => 'Citra Wulandari',
            'organization' => 'Alumni',
            'purpose' => 'Silaturahmi',
            'message' => '',
        ])->assertRedirect(route('admin.visits.index'));
        $manualVisit = GuestVisit::where('name', 'Citra Wulandari')->firstOrFail();
        $this->put(route('admin.visits.update', $manualVisit), [
            'name' => 'Citra Wulandari',
            'organization' => 'Alumni',
            'purpose' => 'Silaturahmi dan bertemu guru',
            'message' => 'Senang bisa berkunjung.',
        ])->assertRedirect(route('admin.visits.index'));
        $this->get(route('admin.visits.edit', $manualVisit))->assertOk()->assertSee('Edit kunjungan');
        $this->get(route('admin.visits.show', $manualVisit))
            ->assertOk()
            ->assertSee('Senang bisa berkunjung.');

        $this->delete(route('admin.visits.destroy', $visit))
            ->assertRedirect(route('admin.visits.index'));
        $this->delete(route('admin.visits.destroy', $manualVisit))
            ->assertRedirect(route('admin.visits.index'));

        $this->assertDatabaseMissing('guest_visits', ['id' => $visit->id]);
        $this->assertDatabaseMissing('guest_visits', ['id' => $manualVisit->id]);
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}

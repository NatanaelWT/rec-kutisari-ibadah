<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\WorshipServiceSchedules\WorshipServiceScheduleBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenatalayanAppTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_root_and_protected_routes(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/ibadah/penatalayan')->assertRedirect('/login');
        $this->get('/pengaturan')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Masuk');
    }

    public function test_steward_can_login_access_schedule_and_logout(): void
    {
        User::query()->create([
            'username' => 'keziaae',
            'password' => Hash::make('rahasia123'),
            'access_scope' => 'pelayan',
            'is_active' => true,
            'session_version' => 1,
        ]);

        $this->post('/login', [
            'username' => 'keziaae',
            'password' => 'rahasia123',
        ])->assertRedirect('/ibadah/penatalayan');

        $this->get('/')
            ->assertRedirect('/ibadah/penatalayan');

        $this->get('/ibadah/penatalayan?month=2026-06')
            ->assertOk()
            ->assertSee('Penatalayan Ibadah Umum')
            ->assertSee('Catatan Update')
            ->assertSee('Arsip Jadwal Bulanan');

        $this->post('/logout')->assertRedirect('/login');
        $this->get('/ibadah/penatalayan')->assertRedirect('/login');
    }

    public function test_invalid_login_fails_and_locks_after_five_attempts(): void
    {
        User::query()->create([
            'username' => 'keziaae',
            'password' => Hash::make('rahasia123'),
            'access_scope' => 'pelayan',
            'is_active' => true,
            'session_version' => 1,
        ]);

        for ($i = 1; $i <= 4; $i++) {
            $this->post('/login', [
                'username' => 'keziaae',
                'password' => 'salah',
            ])->assertRedirect('/login?error=1');
        }

        $response = $this->post('/login', [
            'username' => 'keziaae',
            'password' => 'salah',
        ]);
        $response->assertRedirect();
        $this->assertStringContainsString('error=locked', (string) $response->headers->get('Location'));
    }

    public function test_schedule_save_replace_and_delete_via_http(): void
    {
        $this->actingAsSteward();

        $this->post('/ibadah/penatalayan', [
            'action' => 'save_worship_penatalayan',
            'month' => '2026-06',
            'update_note' => 'Update awal',
            'row_labels' => ['LW', 'Singer', 'Jadwal Latihan'],
            'assignments' => [
                0 => ['Cia', '', '', ''],
                1 => [['Ryan', 'Zerren'], ['', ''], ['', ''], ['', '']],
                2 => ['2026-06-05', '', '', ''],
            ],
        ])->assertRedirect('/ibadah/penatalayan?month=2026-06&saved=1');

        $this->assertDatabaseHas('jadwal_pelayanan_ibadah', [
            'month' => '2026-06',
            'update_note' => 'Update awal',
            'week_index' => 0,
            'service_date' => '2026-06-07',
            'lw_1_name' => 'Cia',
            'singer_1_name' => 'Ryan',
            'singer_2_name' => 'Zerren',
            'training_date' => '2026-06-05',
        ]);
        $this->assertSame(4, DB::table('jadwal_pelayanan_ibadah')->where('month', '2026-06')->count());

        $this->get('/ibadah/penatalayan?month=2026-06')
            ->assertOk()
            ->assertSee('Update awal')
            ->assertSee('Cia')
            ->assertSee('Ryan')
            ->assertSee('Zerren');

        $this->delete('/ibadah/penatalayan/2026-06')
            ->assertRedirect('/ibadah/penatalayan?deleted=1');

        $this->assertDatabaseCount('jadwal_pelayanan_ibadah', 0);
    }

    public function test_schedule_png_export_returns_valid_png(): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('GD extension is required for PNG export.');
        }

        $this->actingAsSteward();
        app(WorshipServiceScheduleBuilder::class)->saveRecord([
            'month' => '2026-06',
            'update_note' => 'Untuk export',
            'rows' => [
                ['role' => 'LW', 'assignments' => ['Cia', '', '', '']],
                ['role' => 'Singer', 'assignments' => ["Ryan\nZerren", '', '', '']],
                ['role' => 'Jadwal Latihan', 'assignments' => ['2026-06-05', '', '', '']],
            ],
        ]);

        $response = $this->get('/ibadah/penatalayan/gambar?month=2026-06')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->assertStringStartsWith("\x89PNG\r\n\x1A\n", $response->getContent());
    }

    public function test_user_can_change_password_from_settings(): void
    {
        $user = $this->actingAsSteward('keziaae');

        $this->get('/pengaturan')
            ->assertOk()
            ->assertSee('Kelola Password')
            ->assertSee('keziaae');

        $this->post('/pengaturan', [
            'current_password' => 'salah',
            'new_password' => 'baru1234',
            'new_password_confirm' => 'baru1234',
        ])->assertRedirect('/pengaturan?error=pw_wrong');

        $this->post('/pengaturan', [
            'current_password' => 'secret123',
            'new_password' => 'baru1234',
            'new_password_confirm' => 'baru1234',
        ])->assertRedirect('/pengaturan?pw_changed=1');

        $this->assertTrue(Hash::check('baru1234', (string) $user->fresh()->password));
    }

    public function test_runtime_schema_health_command_passes(): void
    {
        $this->artisan('rec:schema-health')
            ->expectsOutputToContain('Kontrak schema runtime lengkap (4 tabel).')
            ->assertSuccessful();
    }
}

<?php

namespace Tests\Feature;

use App\Exports\AttendanceExport;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

// Test fitur milik SAK: Export Rekap Excel & Profil Personal
class ExportAndProfileTest extends TestCase
{
    use RefreshDatabase;

    private function buatEvent(User $admin): Event
    {
        return Event::create([
            'nama_kegiatan' => 'Rapat Anggota',
            'tanggal' => '2026-12-15',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'status' => 'buka',
            'created_by' => $admin->id,
        ]);
    }

    public function test_admin_can_download_excel_recap(): void
    {
        Excel::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $event = $this->buatEvent($admin);

        $this->actingAs($admin)
            ->get(route('admin.events.export', $event))
            ->assertOk();

        Excel::assertDownloaded(
            'rekap-presensi-rapat-anggota-2026-12-15.xlsx',
            fn (AttendanceExport $export) => $export->collection()->count() === 0
        );
    }

    public function test_export_contains_attendance_rows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anggota = User::factory()->create(['role' => 'anggota']);
        $event = $this->buatEvent($admin);
        Attendance::create(['user_id' => $anggota->id, 'event_id' => $event->id, 'status' => 'hadir']);

        $export = new AttendanceExport($event);
        $rows = $export->collection();

        $this->assertCount(1, $rows);
        $this->assertSame($anggota->name, $export->map($rows->first())[1]);
    }

    public function test_member_cannot_download_excel_recap(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anggota = User::factory()->create(['role' => 'anggota']);
        $event = $this->buatEvent($admin);

        $this->actingAs($anggota)
            ->get(route('admin.events.export', $event))
            ->assertForbidden();
    }

    public function test_nim_must_be_unique_on_profile_update(): void
    {
        $lain = User::factory()->create(['nim_or_nik' => '111']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'name' => $user->name,
                'nim_or_nik' => $lain->nim_or_nik,
                'email' => $user->email,
            ])
            ->assertSessionHasErrors('nim_or_nik');
    }
}

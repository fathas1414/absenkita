<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttendanceController extends Controller
{
// Anggota menekan tombol "Hadir"
public function hadir(Request $request, Event $event): RedirectResponse
{
    // 1. Sesi harus sedang dibuka
    if (! $event->isOpen()) {
        return back()->with('error', 'Sesi absensi untuk kegiatan ini sedang ditutup.');
    }

    // 2. Waktu kegiatan belum berakhir
    $selesai = $event->tanggal->copy()->setTimeFromTimeString($event->jam_selesai);

    if (now()->greaterThan($selesai)) {
        return back()->with('error', 'Waktu kegiatan sudah berakhir.');
    }

    // 3. Simpan; kalau sudah pernah absen, ambil data yang lama
    $attendance = Attendance::createOrFirst(
        ['user_id' => $request->user()->id, 'event_id' => $event->id],
        ['status' => 'hadir'],
    );

    if (! $attendance->wasRecentlyCreated) {
        return back()->with('error', 'Kamu sudah tercatat hadir di kegiatan ini.');
    }

    return back()->with(
        'success',
        'Kehadiran dicatat pukul ' . $attendance->created_at->format('H:i') . '.'
    );
}

    // Admin melihat daftar hadir satu kegiatan
    public function index(Event $event): View
    {
        $attendances = $event->attendances()
            ->with('user')
            ->oldest()
            ->get();

        return view('admin.attendances.index', compact('event', 'attendances'));
    }

    // Admin mengunduh rekap presensi satu kegiatan dalam format Excel (SAK)
    public function export(Event $event): BinaryFileResponse
    {
        $namaFile = 'rekap-presensi-'
            . Str::slug($event->nama_kegiatan)
            . '-' . $event->tanggal->format('Y-m-d')
            . '.xlsx';

        return Excel::download(new AttendanceExport($event), $namaFile);
    }
}
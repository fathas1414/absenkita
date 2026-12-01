@extends('layouts.admin')

@section('title', 'Monitoring Presensi - ' . $event->nama_kegiatan)

@section('content')
    @php
        $isOpen = $event->status === 'buka';
        $tanggalLabel = \Carbon\Carbon::parse($event->tanggal)->locale('id')->translatedFormat('l, d F Y');
        $jamMulai = substr((string) $event->jam_mulai, 0, 5);
        $jamSelesai = substr((string) $event->jam_selesai, 0, 5);

        $totalHadir = $attendances->count();
        $firstAttendance = $attendances->first();
        $lastAttendance = $attendances->last();

        $firstTime = $firstAttendance
            ? \Carbon\Carbon::parse($firstAttendance->waktu_hadir ?? $firstAttendance->created_at)->timezone('Asia/Jakarta')->format('H:i') . ' WIB'
            : '-';
        $lastTime = $lastAttendance
            ? \Carbon\Carbon::parse($lastAttendance->waktu_hadir ?? $lastAttendance->created_at)->timezone('Asia/Jakarta')->format('H:i') . ' WIB'
            : '-';
    @endphp

    {{-- Back Navigation --}}
    <div class="no-print">
        <a
            href="{{ route('admin.events.index') }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-600 transition hover:text-emerald-800"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Manajemen Kegiatan</span>
        </a>
    </div>

    {{-- Event Header & Live Controls --}}
    <div class="mt-4 flex flex-col gap-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl font-bold tracking-tight text-stone-900 sm:text-2xl">
                    {{ $event->nama_kegiatan }}
                </h1>
                @if ($isOpen)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                        <span class="h-2 w-2 rounded-full bg-emerald-600 animate-pulse"></span>
                        Absensi Dibuka
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-200 px-3 py-1 text-xs font-semibold text-stone-700">
                        <span class="h-2 w-2 rounded-full bg-stone-500"></span>
                        Absensi Ditutup
                    </span>
                @endif
            </div>
            <p class="mt-1.5 text-sm text-stone-600">
                {{ $tanggalLabel }} &middot; {{ $jamMulai }} - {{ $jamSelesai }} WIB
            </p>
        </div>

        <div class="no-print flex flex-wrap items-center gap-2.5">
            <form method="POST" action="{{ route('admin.events.toggle', $event) }}">
                @csrf
                @method('PATCH')
                <button
                    type="submit"
                    class="rounded-xl px-4 py-2 text-xs font-semibold transition {{ $isOpen ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-800 text-white hover:bg-emerald-900' }}"
                >
                    {{ $isOpen ? 'Tutup Absensi' : 'Buka Absensi' }}
                </button>
            </form>

            <button
                type="button"
                onclick="window.location.reload()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3.5 py-2 text-xs font-semibold text-stone-700 transition hover:bg-stone-100"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Refresh</span>
            </button>

            <a
                href="{{ route('admin.events.export', $event) }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-800 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                </svg>
                <span>Export Excel</span>
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3.5 py-2 text-xs font-semibold text-stone-700 transition hover:bg-stone-100"
            >
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-2 0H8v4h8v-4z" />
                </svg>
                <span>Cetak</span>
            </button>
        </div>
    </div>

    {{-- Live Attendance Stats --}}
    <section class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Total Hadir</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-900">
                {{ $totalHadir }}
                <span class="text-sm font-semibold text-emerald-700">Anggota</span>
            </p>
            <p class="mt-1 text-xs text-emerald-700/90">Tercatat tervalidasi anti-duplikasi</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Presensi Pertama</p>
            <p class="mt-2 text-2xl font-bold text-stone-900">{{ $firstTime }}</p>
            <p class="mt-1 text-xs text-stone-500">Peserta paling awal hadir</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Presensi Terbaru</p>
            <p class="mt-2 text-2xl font-bold text-stone-900">{{ $lastTime }}</p>
            <p class="mt-1 text-xs text-stone-500">Timestamp kehadiran terakhir</p>
        </div>
    </section>

    {{-- Attendance List --}}
    <section class="mt-6 rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-stone-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-stone-900">Daftar Kehadiran Anggota</h2>
                <p class="text-xs text-stone-500">Urutan berdasarkan waktu konfirmasi kehadiran (timestamp).</p>
            </div>

            @if ($attendances->isNotEmpty())
                <div class="no-print relative w-full sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                    <input
                        type="text"
                        id="attendance-search"
                        placeholder="Cari nama atau NIM..."
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 py-2 pl-9 pr-3 text-xs text-stone-800 placeholder-stone-400 focus:border-emerald-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-700/20"
                    >
                </div>
            @endif
        </div>

        @if ($attendances->isEmpty())
            <div class="px-6 py-12 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-stone-100 text-stone-500">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-semibold text-stone-900">Belum ada presensi masuk</p>
                <p class="mt-1 text-xs text-stone-500">
                    @if ($isOpen)
                        Sesi sedang dibuka. Daftar hadir akan muncul di sini saat anggota menekan tombol Hadir.
                    @else
                        Buka sesi absensi terlebih dahulu agar anggota dapat mencatat kehadirannya.
                    @endif
                </p>
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50/70 text-xs font-semibold uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="w-14 px-5 py-3">No</th>
                            <th class="px-5 py-3">Anggota</th>
                            <th class="px-5 py-3">NIM / Email</th>
                            <th class="px-5 py-3">Waktu Hadir</th>
                            <th class="px-5 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($attendances as $index => $attendance)
                            @php
                                $user = $attendance->user;
                                $nama = $user->name ?? 'Anggota #' . $attendance->user_id;
                                $nimOrEmail = $user->nim_or_nik ?? $user->email ?? '-';
                                $email = $user->email ?? '';
                                $timestamp = \Carbon\Carbon::parse($attendance->waktu_hadir ?? $attendance->created_at)->timezone('Asia/Jakarta');
                            @endphp
                            <tr
                                class="attendance-row transition hover:bg-stone-50/70"
                                data-search="{{ strtolower($nama . ' ' . $nimOrEmail . ' ' . $email) }}"
                            >
                                <td class="px-5 py-3.5 text-xs font-semibold text-stone-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold uppercase text-emerald-800">
                                            {{ strtoupper(substr($nama, 0, 2)) }}
                                        </span>
                                        <span class="font-semibold text-stone-900">{{ $nama }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="text-xs font-medium text-stone-700">{{ $nimOrEmail }}</p>
                                    @if ($email && $nimOrEmail !== $email)
                                        <p class="text-[11px] text-stone-400">{{ $email }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-semibold text-stone-900">{{ $timestamp->format('H:i') }} WIB</span>
                                    <span class="block text-[11px] text-stone-400">{{ $timestamp->locale('id')->translatedFormat('d M Y') }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Hadir
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile List --}}
            <div class="divide-y divide-stone-100 sm:hidden">
                @foreach ($attendances as $index => $attendance)
                    @php
                        $user = $attendance->user;
                        $nama = $user->name ?? 'Anggota #' . $attendance->user_id;
                        $nimOrEmail = $user->nim_or_nik ?? $user->email ?? '-';
                        $email = $user->email ?? '';
                        $timestamp = \Carbon\Carbon::parse($attendance->waktu_hadir ?? $attendance->created_at)->timezone('Asia/Jakarta');
                    @endphp
                    <div
                        class="attendance-row flex items-center justify-between gap-3 p-4"
                        data-search="{{ strtolower($nama . ' ' . $nimOrEmail . ' ' . $email) }}"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold uppercase text-emerald-800">
                                {{ strtoupper(substr($nama, 0, 2)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-stone-900">{{ $nama }}</p>
                                <p class="truncate text-xs text-stone-500">{{ $nimOrEmail }}</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="inline-block rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-800">
                                Hadir
                            </span>
                            <p class="mt-1 text-xs font-medium text-stone-600">{{ $timestamp->format('H:i') }} WIB</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <p id="attendance-empty-filter" class="hidden border-t border-stone-100 py-8 text-center text-xs text-stone-500">
                Tidak ada peserta yang sesuai dengan pencarian.
            </p>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('attendance-search');
        const rows = document.querySelectorAll('.attendance-row');
        const emptyMsg = document.getElementById('attendance-empty-filter');

        if (!searchInput || !rows.length) return;

        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const hay = row.dataset.search || '';
                const match = !q || hay.includes(q);
                row.classList.toggle('hidden', !match);
                if (match) visible++;
            });

            emptyMsg?.classList.toggle('hidden', visible > 0);
        });
    })();
</script>
@endpush
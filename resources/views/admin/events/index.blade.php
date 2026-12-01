@extends('layouts.admin')

@section('title', 'Manajemen Kegiatan')

@section('content')
    @php
        $totalEvents = $events->count();
        $openEvents = $events->where('status', 'buka')->count();
        $totalAttendances = $events->sum('attendances_count');
    @endphp

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900">
                Manajemen Kegiatan
            </h1>
            <p class="mt-1 text-sm text-stone-500">
                Buat jadwal agenda, buka atau tutup sesi presensi secara real-time, dan pantau kehadiran anggota.
            </p>
        </div>

        <a
            href="{{ route('admin.events.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kegiatan</span>
        </a>
    </div>

    {{-- Summary KPI Cards --}}
    <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Kegiatan</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-stone-100 text-stone-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-stone-900">{{ $totalEvents }}</p>
            <p class="mt-1 text-xs text-stone-500">Agenda terdaftar di sistem</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Sesi Absensi Dibuka</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-emerald-800">{{ $openEvents }}</p>
            <p class="mt-1 text-xs text-stone-500">Kegiatan aktif menerima presensi</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Presensi</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-stone-900">{{ $totalAttendances }}</p>
            <p class="mt-1 text-xs text-stone-500">Akumulasi kehadiran tercatat</p>
        </div>
    </section>

    {{-- Search & Filter Controls --}}
    @if ($events->isNotEmpty())
        <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                </svg>
                <input
                    type="text"
                    id="event-search"
                    placeholder="Cari nama kegiatan..."
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 py-2 pl-10 pr-4 text-sm text-stone-800 placeholder-stone-400 focus:border-emerald-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-700/20"
                >
            </div>

            <div class="flex items-center gap-2" role="group" aria-label="Filter status kegiatan">
                <button type="button" data-filter="all" class="filter-btn rounded-xl bg-emerald-800 px-3.5 py-2 text-xs font-semibold text-white transition">
                    Semua
                </button>
                <button type="button" data-filter="buka" class="filter-btn rounded-xl bg-stone-100 px-3.5 py-2 text-xs font-semibold text-stone-600 transition hover:bg-stone-200">
                    Dibuka
                </button>
                <button type="button" data-filter="tutup" class="filter-btn rounded-xl bg-stone-100 px-3.5 py-2 text-xs font-semibold text-stone-600 transition hover:bg-stone-200">
                    Ditutup
                </button>
            </div>
        </div>
    @endif

    {{-- Event List --}}
    @if ($events->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h2 class="mt-4 text-lg font-semibold text-stone-900">Belum ada kegiatan</h2>
            <p class="mx-auto mt-1 max-w-sm text-sm text-stone-500">
                Mulai buat agenda rapat atau kegiatan organisasi agar anggota dapat melakukan presensi.
            </p>
            <a
                href="{{ route('admin.events.create') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Buat Kegiatan Pertama</span>
            </a>
        </div>
    @else
        {{-- Desktop Table --}}
        <div class="mt-5 hidden overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50/80 text-xs font-semibold uppercase tracking-wider text-stone-500">
                    <tr>
                        <th class="px-5 py-3.5">Kegiatan</th>
                        <th class="px-5 py-3.5">Jadwal</th>
                        <th class="px-5 py-3.5">Status Sesi</th>
                        <th class="px-5 py-3.5">Presensi</th>
                        <th class="px-5 py-3.5 text-right">Kontrol & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($events as $event)
                        @php
                            $isOpen = $event->status === 'buka';
                            $tanggalLabel = \Carbon\Carbon::parse($event->tanggal)->locale('id')->translatedFormat('l, d F Y');
                            $jamMulai = substr((string) $event->jam_mulai, 0, 5);
                            $jamSelesai = substr((string) $event->jam_selesai, 0, 5);
                        @endphp
                        <tr
                            class="event-item transition hover:bg-stone-50/70"
                            data-name="{{ strtolower($event->nama_kegiatan) }}"
                            data-status="{{ $event->status }}"
                        >
                            <td class="px-5 py-4">
                                <p class="font-semibold text-stone-900">{{ $event->nama_kegiatan }}</p>
                            </td>
                            <td class="px-5 py-4 text-stone-600">
                                <p class="font-medium text-stone-800">{{ $tanggalLabel }}</p>
                                <p class="text-xs text-stone-500">{{ $jamMulai }} - {{ $jamSelesai }} WIB</p>
                            </td>
                            <td class="px-5 py-4">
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
                            </td>
                            <td class="px-5 py-4">
                                <a
                                    href="{{ route('admin.events.attendances', $event) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100"
                                >
                                    <span>{{ $event->attendances_count ?? 0 }} Hadir</span>
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    {{-- Toggle Buka/Tutup --}}
                                    <form method="POST" action="{{ route('admin.events.toggle', $event) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $isOpen ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-800 text-white hover:bg-emerald-900' }}"
                                        >
                                            {{ $isOpen ? 'Tutup Sesi' : 'Buka Sesi' }}
                                        </button>
                                    </form>

                                    {{-- Monitoring Live --}}
                                    <a
                                        href="{{ route('admin.events.attendances', $event) }}"
                                        class="rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-700 transition hover:bg-stone-100"
                                    >
                                        Monitor
                                    </a>

                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('admin.events.edit', $event) }}"
                                        class="rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-700 transition hover:bg-stone-100"
                                    >
                                        Edit
                                    </a>

                                    {{-- Hapus --}}
                                    <form
                                        method="POST"
                                        action="{{ route('admin.events.destroy', $event) }}"
                                        onsubmit="return confirm('Hapus kegiatan {{ addslashes($event->nama_kegiatan) }}? Data kehadiran pada kegiatan ini juga akan ikut terhapus.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="mt-5 space-y-3 md:hidden">
            @foreach ($events as $event)
                @php
                    $isOpen = $event->status === 'buka';
                    $tanggalLabel = \Carbon\Carbon::parse($event->tanggal)->locale('id')->translatedFormat('l, d F Y');
                    $jamMulai = substr((string) $event->jam_mulai, 0, 5);
                    $jamSelesai = substr((string) $event->jam_selesai, 0, 5);
                @endphp
                <article
                    class="event-item rounded-2xl border border-stone-200 bg-white p-4 shadow-sm"
                    data-name="{{ strtolower($event->nama_kegiatan) }}"
                    data-status="{{ $event->status }}"
                >
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-base font-semibold leading-snug text-stone-900">
                            {{ $event->nama_kegiatan }}
                        </h2>
                        @if ($isOpen)
                            <span class="shrink-0 rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                                Dibuka
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-stone-200 px-2.5 py-1 text-[11px] font-semibold text-stone-700">
                                Ditutup
                            </span>
                        @endif
                    </div>

                    <p class="mt-1.5 text-xs text-stone-600">
                        {{ $tanggalLabel }}, {{ $jamMulai }} - {{ $jamSelesai }} WIB
                    </p>

                    <div class="mt-3 flex items-center justify-between border-t border-stone-100 pt-3">
                        <span class="text-xs font-semibold text-emerald-800">
                            {{ $event->attendances_count ?? 0 }} Anggota Hadir
                        </span>

                        <div class="flex items-center gap-2">
                            <a
                                href="{{ route('admin.events.attendances', $event) }}"
                                class="rounded-lg border border-stone-200 px-2.5 py-1.5 text-xs font-semibold text-stone-700"
                            >
                                Monitor
                            </a>
                            <a
                                href="{{ route('admin.events.edit', $event) }}"
                                class="rounded-lg border border-stone-200 px-2.5 py-1.5 text-xs font-semibold text-stone-700"
                            >
                                Edit
                            </a>
                        </div>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <form method="POST" action="{{ route('admin.events.toggle', $event) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="w-full rounded-xl py-2 text-xs font-semibold {{ $isOpen ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-800 text-white' }}"
                            >
                                {{ $isOpen ? 'Tutup Sesi' : 'Buka Sesi' }}
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('admin.events.destroy', $event) }}"
                            onsubmit="return confirm('Hapus kegiatan {{ addslashes($event->nama_kegiatan) }}?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="w-full rounded-xl border border-rose-200 bg-rose-50 py-2 text-xs font-semibold text-rose-700"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <p id="empty-filter-msg" class="mt-6 hidden rounded-2xl border border-stone-200 bg-white py-8 text-center text-sm text-stone-500">
            Tidak ada kegiatan yang cocok dengan pencarian atau filter.
        </p>
    @endif
@endsection

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('event-search');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.event-item');
        const emptyMsg = document.getElementById('empty-filter-msg');

        if (!items.length) return;

        let activeFilter = 'all';

        function applyFilter() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            let visibleDesktop = 0;

            items.forEach((el) => {
                const name = el.dataset.name || '';
                const status = el.dataset.status || '';
                const matchesQuery = !query || name.includes(query);
                const matchesStatus = activeFilter === 'all' || status === activeFilter;

                if (matchesQuery && matchesStatus) {
                    el.classList.remove('hidden');
                    visibleDesktop++;
                } else {
                    el.classList.add('hidden');
                }
            });

            if (emptyMsg) {
                emptyMsg.classList.toggle('hidden', visibleDesktop > 0);
            }
        }

        searchInput?.addEventListener('input', applyFilter);

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeFilter = btn.dataset.filter || 'all';
                filterBtns.forEach((b) => {
                    const isActive = b === btn;
                    b.classList.toggle('bg-emerald-800', isActive);
                    b.classList.toggle('text-white', isActive);
                    b.classList.toggle('bg-stone-100', !isActive);
                    b.classList.toggle('text-stone-600', !isActive);
                });
                applyFilter();
            });
        });
    })();
</script>
@endpush
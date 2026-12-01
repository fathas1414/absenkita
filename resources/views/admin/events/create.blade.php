@extends('layouts.admin')

@section('title', 'Buat Kegiatan Baru')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a
            href="{{ route('admin.events.index') }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-600 transition hover:text-emerald-800"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Daftar Kegiatan</span>
        </a>

        <div class="mt-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-xl font-bold tracking-tight text-stone-900">
                Tambah Kegiatan Baru
            </h1>
            <p class="mt-1 text-sm text-stone-500">
                Isi detail jadwal kegiatan agar siap digunakan untuk presensi anggota.
            </p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold">Periksa kembali input berikut:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.events.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="nama_kegiatan" class="block text-sm font-semibold text-stone-800">
                        Nama Kegiatan
                    </label>
                    <input
                        type="text"
                        id="nama_kegiatan"
                        name="nama_kegiatan"
                        value="{{ old('nama_kegiatan') }}"
                        placeholder="Contoh: Rapat Rutin Pengurus"
                        required
                        class="mt-1.5 w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20"
                    >
                    @error('nama_kegiatan')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal" class="block text-sm font-semibold text-stone-800">
                        Tanggal Pelaksanaan
                    </label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                        required
                        class="mt-1.5 w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20"
                    >
                    @error('tanggal')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="jam_mulai" class="block text-sm font-semibold text-stone-800">
                            Jam Mulai
                        </label>
                        <input
                            type="time"
                            id="jam_mulai"
                            name="jam_mulai"
                            value="{{ old('jam_mulai', '19:00') }}"
                            required
                            class="mt-1.5 w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20"
                        >
                        @error('jam_mulai')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_selesai" class="block text-sm font-semibold text-stone-800">
                            Jam Selesai
                        </label>
                        <input
                            type="time"
                            id="jam_selesai"
                            name="jam_selesai"
                            value="{{ old('jam_selesai', '21:00') }}"
                            required
                            class="mt-1.5 w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20"
                        >
                        @error('jam_selesai')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <span class="block text-sm font-semibold text-stone-800">Status Awal Sesi Absensi</span>
                    <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="status"
                                value="buka"
                                {{ old('status', 'tutup') === 'buka' ? 'checked' : '' }}
                                class="peer sr-only"
                            >
                            <div class="rounded-xl border border-stone-200 p-3.5 transition peer-checked:border-emerald-700 peer-checked:bg-emerald-50/70">
                                <p class="text-sm font-semibold text-stone-900">Buka Sekarang</p>
                                <p class="mt-0.5 text-xs text-stone-500">Anggota bisa langsung menekan Hadir.</p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="status"
                                value="tutup"
                                {{ old('status', 'tutup') === 'tutup' ? 'checked' : '' }}
                                class="peer sr-only"
                            >
                            <div class="rounded-xl border border-stone-200 p-3.5 transition peer-checked:border-emerald-700 peer-checked:bg-emerald-50/70">
                                <p class="text-sm font-semibold text-stone-900">Tutup Sementara</p>
                                <p class="mt-0.5 text-xs text-stone-500">Dibuka nanti saat acara dimulai.</p>
                            </div>
                        </label>
                    </div>
                    @error('status')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('admin.events.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900"
                    >
                        Simpan Kegiatan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
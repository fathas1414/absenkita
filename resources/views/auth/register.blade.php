<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - Absen Kita</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#2f5545] via-[#3c6753] to-[#274537] font-sans antialiased">

    {{-- Gelembung dekoratif latar --}}
    <div class="pointer-events-none absolute -left-10 top-10 h-40 w-40 rounded-full bg-white/10 blur-sm"></div>
    <div class="pointer-events-none absolute left-1/3 -top-10 h-56 w-56 rounded-full bg-white/10 blur-sm"></div>
    <div class="pointer-events-none absolute -bottom-16 right-10 h-64 w-64 rounded-full bg-white/10 blur-sm"></div>
    <div class="pointer-events-none absolute bottom-10 left-1/4 h-6 w-6 rounded-full bg-white/20"></div>

    <main class="relative flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-5xl overflow-hidden rounded-[2rem] bg-[#35604d] shadow-2xl md:min-h-[34rem]">

            {{-- Panel putih berbentuk blob (desktop) --}}
            <svg class="absolute inset-y-0 left-0 hidden h-full w-[68%] md:block" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 0 H55 C 47 22, 82 38, 70 64 C 62 82, 50 90, 54 100 H0 Z" fill="#ffffff"/>
            </svg>

            <div class="relative md:flex md:min-h-[34rem]">

                {{-- Kiri: ilustrasi --}}
                <div class="relative hidden md:flex md:w-[58%] md:flex-col md:justify-between md:p-8">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-square.jpg') }}" alt="Logo Absen Kita" class="h-11 w-11 rounded-xl object-cover">
                        <div class="leading-tight">
                            <p class="text-lg font-extrabold text-emerald-900">Absen Kita</p>
                            <p class="text-[11px] text-emerald-700">Sistem Informasi Absensi Organisasi</p>
                        </div>
                    </div>

                    <div class="relative mx-auto flex h-64 w-72 items-center justify-center">
                        <div class="absolute inset-0 rounded-[45%_55%_50%_50%/55%_45%_55%_45%] bg-[#b3c79a]/60"></div>
                        <div class="absolute left-6 top-4 h-10 w-10 rounded-full bg-white/60"></div>
                        <div class="absolute bottom-6 right-8 h-7 w-7 rounded-full bg-white/60"></div>
                        <svg viewBox="0 0 21 21" class="relative h-44 w-44" fill="#688259" shape-rendering="crispEdges" aria-hidden="true"><rect x="11" y="0" width="8" height="1"/><rect x="10" y="1" width="2" height="1"/><rect x="13" y="1" width="7" height="1"/><rect x="10" y="2" width="10" height="1"/><rect x="10" y="3" width="10" height="1"/><rect x="10" y="4" width="10" height="1"/><rect x="10" y="5" width="10" height="1"/><rect x="10" y="6" width="5" height="1"/><rect x="10" y="7" width="8" height="1"/><rect x="0" y="8" width="1" height="1"/><rect x="9" y="8" width="6" height="1"/><rect x="0" y="9" width="1" height="1"/><rect x="8" y="9" width="7" height="1"/><rect x="0" y="10" width="2" height="1"/><rect x="6" y="10" width="9" height="1"/><rect x="15" y="10" width="2" height="1"/><rect x="0" y="11" width="2" height="1"/><rect x="5" y="11" width="10" height="1"/><rect x="16" y="11" width="1" height="1"/><rect x="0" y="12" width="14" height="1"/><rect x="1" y="13" width="13" height="1"/><rect x="2" y="14" width="11" height="1"/><rect x="3" y="15" width="10" height="1"/><rect x="4" y="16" width="8" height="1"/><rect x="5" y="17" width="6" height="1"/><rect x="5" y="18" width="2" height="1"/><rect x="10" y="18" width="2" height="1"/><rect x="5" y="19" width="2" height="1"/><rect x="10" y="19" width="2" height="1"/><rect x="5" y="20" width="3" height="1"/><rect x="10" y="20" width="3" height="1"/></svg>
                    </div>

                    <p class="text-[10px] text-gray-500">&copy; {{ date('Y') }} Absen Kita<br>Sistem Informasi Absensi Organisasi</p>
                </div>

                {{-- Kanan: form login --}}
                <div class="px-8 py-8 text-white sm:px-14 md:w-[42%] md:self-center md:px-10 lg:px-14">

                    {{-- Logo versi mobile --}}
                    <div class="mb-6 flex items-center gap-3 md:hidden">
                        <img src="{{ asset('images/logo-square.jpg') }}" alt="Logo Absen Kita" class="h-10 w-10 rounded-lg object-cover">
                        <p class="text-lg font-extrabold">Absen Kita</p>
                    </div>

                    <h1 class="text-3xl font-bold">Daftar</h1>

                    <form method="POST" action="{{ route('register') }}" class="mt-5">
                        @csrf

                        <label for="name" class="block text-sm font-medium">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            class="mt-1 block w-full rounded-full border-0 bg-black/25 px-5 py-2 text-sm text-white placeholder-white/60 focus:bg-black/35 focus:ring-2 focus:ring-[#6aa8a0]">
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-200" />

                        <label for="nim_or_nik" class="mt-3 block text-sm font-medium">NIM / NIK</label>
                        <input id="nim_or_nik" type="text" name="nim_or_nik" value="{{ old('nim_or_nik') }}" required autocomplete="off"
                            placeholder="Masukkan NIM / NIK"
                            class="mt-1 block w-full rounded-full border-0 bg-black/25 px-5 py-2 text-sm text-white placeholder-white/60 focus:bg-black/35 focus:ring-2 focus:ring-[#6aa8a0]">
                        <x-input-error :messages="$errors->get('nim_or_nik')" class="mt-1 text-red-200" />

                        <label for="email" class="mt-3 block text-sm font-medium">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            placeholder="Masukkan email"
                            class="mt-1 block w-full rounded-full border-0 bg-black/25 px-5 py-2 text-sm text-white placeholder-white/60 focus:bg-black/35 focus:ring-2 focus:ring-[#6aa8a0]">
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-200" />

                        <label for="password" class="mt-3 block text-sm font-medium">Kata Sandi</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="mt-1 block w-full rounded-full border-0 bg-black/25 px-5 py-2 text-sm text-white placeholder-white/60 focus:bg-black/35 focus:ring-2 focus:ring-[#6aa8a0]">
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-200" />

                        <label for="password_confirmation" class="mt-3 block text-sm font-medium">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                            class="mt-1 block w-full rounded-full border-0 bg-black/25 px-5 py-2 text-sm text-white placeholder-white/60 focus:bg-black/35 focus:ring-2 focus:ring-[#6aa8a0]">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-200" />

                        <button type="submit"
                            class="mt-5 w-full rounded-full bg-[#6aa8a0] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#7dbab2]">
                            Daftar
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs">
                        Sudah punya akun?<br>
                        <a href="{{ route('login') }}" class="text-[#9fd3cb] underline">Masuk Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
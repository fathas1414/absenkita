{{-- Halaman Manajemen Profil Personal (SAK): admin pakai layout admin, anggota pakai layout master --}}
@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.master')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-stone-900">Profil Saya</h1>
        <p class="mt-1 text-sm text-stone-500">Perbarui data diri dan kata sandi akunmu.</p>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            @include('profile.partials.update-password-form')
        </div>
    </div>
@endsection

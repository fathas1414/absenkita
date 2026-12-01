<section>
    <header>
        <h2 class="text-lg font-bold text-stone-900">Informasi Profil</h2>
        <p class="mt-1 text-sm text-stone-500">Ubah nama, NIM / NIK, dan email akunmu.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-semibold text-stone-700">Nama Lengkap</label>
            <input id="name" name="name" type="text" required autocomplete="name"
                value="{{ old('name', $user->name) }}"
                class="mt-1.5 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
            @error('name') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="nim_or_nik" class="block text-sm font-semibold text-stone-700">NIM / NIK</label>
            <input id="nim_or_nik" name="nim_or_nik" type="text" required maxlength="30"
                value="{{ old('nim_or_nik', $user->nim_or_nik) }}"
                class="mt-1.5 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
            @error('nim_or_nik') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-stone-700">Email</label>
            <input id="email" name="email" type="email" required autocomplete="username"
                value="{{ old('email', $user->email) }}"
                class="mt-1.5 block w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
            @error('email') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-medium text-emerald-700">Profil berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>

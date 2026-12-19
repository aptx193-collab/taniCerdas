@php $user = auth()->user(); @endphp

<x-app-layout>
    <h1 class="font-display text-5xl leading-none text-tua">Akun</h1>
    <p class="mt-2 text-muted">Atur data diri dan keamanan akunmu.</p>
    <p class="mt-3 inline-block rounded-full px-3 py-1 text-xs font-bold {{ $user->adalahAdmin() ? 'bg-tua text-white' : 'bg-lembut text-tua' }}">
        Peran: {{ $user->adalahAdmin() ? 'Admin' : 'Petani' }}
    </p>

    <div class="mt-10 max-w-xl space-y-14">

        <section>
            <h2 class="font-display text-3xl text-tua">Data diri</h2>
            @if (session('status') === 'profile-updated')
                <div role="status" class="mt-4 rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua">Data diri tersimpan.</div>
            @endif
            <form method="POST" action="{{ route('profile.update') }}" novalidate class="mt-4 space-y-5">
                @csrf
                @method('PATCH')
                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" />
                </div>
                <x-primary-button>Simpan</x-primary-button>
            </form>
        </section>

        <section class="border-t border-garis pt-10">
            <h2 class="font-display text-3xl text-tua">Ubah kata sandi</h2>
            @if (session('status') === 'password-updated')
                <div role="status" class="mt-4 rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua">Kata sandi diperbarui.</div>
            @endif
            <form method="POST" action="{{ route('password.update') }}" novalidate class="mt-4 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <x-input-label for="current_password" value="Kata sandi saat ini" />
                    <x-text-input id="current_password" name="current_password" type="password" autocomplete="current-password" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" />
                </div>
                <div>
                    <x-input-label for="password" value="Kata sandi baru" />
                    <x-text-input id="password" name="password" type="password" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" />
                </div>
                <div>
                    <x-input-label for="password_confirmation" value="Ulangi kata sandi baru" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
                </div>
                <x-primary-button>Perbarui kata sandi</x-primary-button>
            </form>
        </section>

        <section class="border-t border-garis pt-10">
            <h2 class="font-display text-3xl text-tua">Keluar</h2>
            <p class="mt-2 text-muted">Akhiri sesi di perangkat ini.</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <x-secondary-button type="submit">Keluar</x-secondary-button>
            </form>
        </section>

        @unless ($user->adalahAdmin())
            <section class="border-t border-garis pt-10" x-data="{ buka: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
            <h2 class="font-display text-3xl text-cabai">Hapus akun</h2>
            <p class="mt-2 text-muted">Semua lahan, musim tanam, biaya, dan panenmu ikut terhapus permanen dan tidak bisa dikembalikan.</p>

            <button type="button" @click="buka = !buka" class="mt-4 text-sm font-bold text-cabai hover:underline" x-text="buka ? 'Batal' : 'Hapus akun saya'"></button>

            <form x-show="buka" x-transition method="POST" action="{{ route('profile.destroy') }}" novalidate class="mt-4 space-y-4 rounded-2xl border border-cabai bg-white p-5"
                onsubmit="return confirm('Hapus akun beserta semua datanya? Ini tidak bisa dikembalikan.')">
                @csrf
                @method('DELETE')

                <div>
                    <x-input-label for="hapus_password" value="Masukkan kata sandi untuk melanjutkan" />
                    <x-text-input id="hapus_password" name="password" type="password" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" />
                </div>

                <x-danger-button>Hapus akun permanen</x-danger-button>
            </form>
        </section>
    @endunless
    </div>
</x-app-layout>
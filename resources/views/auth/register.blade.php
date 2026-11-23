<x-guest-layout>
    <h1 class="mt-10 font-display text-5xl leading-none text-tua lg:mt-0">Buat akun</h1>
    <p class="mt-3 text-muted">Mulai mencatat usaha tanimu dengan rapi. Datamu hanya bisa dilihat olehmu.</p>

    <form method="POST" action="{{ route('register') }}" novalidate x-data="{ lihat: false }" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" name="password" x-bind:type="lihat ? 'text' : 'password'" type="password" autocomplete="new-password" />
            <p class="mt-1 text-sm text-muted">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
            <x-text-input id="password_confirmation" name="password_confirmation" x-bind:type="lihat ? 'text' : 'password'" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
            <label class="mt-2 flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" x-model="lihat" class="rounded border-garis text-tua focus:ring-tua"> Tampilkan kata sandi
            </label>
        </div>

        <x-primary-button class="w-full">Daftar</x-primary-button>
    </form>

    <p class="mt-8 text-center text-muted">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-daun hover:text-tua">Masuk</a>
    </p>
</x-guest-layout>
<x-guest-layout>
    <h1 class="mt-10 font-display text-5xl leading-none text-tua lg:mt-0">Masuk</h1>
    <p class="mt-3 text-muted">Selamat datang kembali. Masuk untuk melanjutkan pencatatan.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" novalidate x-data="{ lihat: false }" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" name="password" x-bind:type="lihat ? 'text' : 'password'" type="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
            <label class="mt-2 flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" x-model="lihat" class="rounded border-garis text-tua focus:ring-tua"> Tampilkan kata sandi
            </label>
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="flex items-center gap-2 text-sm text-muted">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-garis text-tua focus:ring-tua"> Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-bold text-daun hover:text-tua">Lupa kata sandi?</a>
            @endif
        </div>

        <x-primary-button class="w-full">Masuk</x-primary-button>
    </form>

    <p class="mt-8 text-center text-muted">
        Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-daun hover:text-tua">Daftar</a>
    </p>
</x-guest-layout>
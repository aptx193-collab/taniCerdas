<x-guest-layout>
    <h1 class="mt-10 font-display text-5xl leading-none text-tua lg:mt-0">Lupa kata sandi</h1>
    <p class="mt-3 text-muted">Masukkan emailmu. Kami kirim tautan untuk mengatur ulang kata sandi.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" novalidate class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">Kirim tautan atur ulang</x-primary-button>
    </form>

    <p class="mt-8 text-center text-muted">
        Ingat kata sandimu? <a href="{{ route('login') }}" class="font-bold text-daun hover:text-tua">Masuk</a>
    </p>
</x-guest-layout>
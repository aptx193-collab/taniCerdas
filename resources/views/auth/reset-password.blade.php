<x-guest-layout>
    <h1 class="mt-10 font-display text-5xl leading-none text-tua lg:mt-0">Atur ulang kata sandi</h1>
    <p class="mt-3 text-muted">Buat kata sandi baru untuk akunmu.</p>

    <form method="POST" action="{{ route('password.store') }}" novalidate class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi baru" />
            <x-text-input id="password" type="password" name="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Ulangi kata sandi baru" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full">Simpan kata sandi baru</x-primary-button>
    </form>
</x-guest-layout>
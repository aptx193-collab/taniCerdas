@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua disabled:bg-lembut']) }}>
@props(['status' => null])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua']) }}>{{ $status }}</div>
@endif
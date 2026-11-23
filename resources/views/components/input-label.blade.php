@props(['value'])

@props(['value' => null])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-muted']) }}>{{ $value ?? $slot }}</label>

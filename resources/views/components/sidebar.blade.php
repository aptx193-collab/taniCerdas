@php
    $utama = config('menu.utama');
    $kelola = config('menu.kelola');
@endphp

<aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-tua px-6 py-8 text-white lg:flex print:hidden">
    <a href="{{ route('dashboard') }}" class="font-display text-3xl leading-none">tani<span class="italic text-padi">Cerdas</span></a>

    <a href="{{ route('catat.index') }}" class="mt-9 flex items-center justify-between rounded-full bg-padi px-5 py-3 font-bold text-tua hover:brightness-105">
        <span>Catat biaya</span>
        <x-icon name="plus" class="h-5 w-5" />
    </a>

    <nav class="mt-9 flex-1 overflow-y-auto" aria-label="Menu utama">
        @foreach ($utama as $item)
            @if ($item['route'])
                @php $aktif = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 py-3 font-semibold {{ $aktif ? 'text-white' : 'text-white/60 hover:text-white' }}">
                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                    {{ $item['label'] }}
                    @if ($aktif)
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-padi"></span>
                    @endif
                </a>
            @else
                <span class="flex items-center gap-3 py-3 font-semibold text-white/60" aria-disabled="true">
                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                    {{ $item['label'] }}
                    <span class="ml-auto text-xs">segera</span>
                </span>
            @endif
        @endforeach

        <p class="pb-1 pt-7 text-xs font-semibold text-white/60">Usaha tani</p>
        @foreach ($kelola as $item)
            @php $aktif = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center justify-between py-2 text-sm font-semibold {{ $aktif ? 'text-white' : 'text-white/60 hover:text-white' }}">
                {{ $item['label'] }}
                @if ($aktif)
                    <span class="h-1.5 w-1.5 rounded-full bg-padi"></span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="flex items-center gap-3 border-t border-white/15 pt-5">
        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 font-display text-xl">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold">{{ Auth::user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-white/60 hover:text-white">Keluar</button>
            </form>
        </div>
    </div>
</aside>
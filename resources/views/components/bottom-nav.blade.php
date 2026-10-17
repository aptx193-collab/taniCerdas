@php $menu = config('menu'); @endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-garis bg-kertas/95 backdrop-blur lg:hidden" aria-label="Menu utama">
    <div class="mx-auto grid max-w-lg grid-cols-5 items-end px-2 pb-2 pt-1">
        @foreach ($menu as $item)
            @if ($loop->index === 2)
                <div class="flex justify-center">
                    <a href="#" aria-label="Catat dengan kalimat"
                       class="-mt-7 flex h-14 w-14 items-center justify-center rounded-full bg-padi text-tua ring-4 ring-kertas">
                        <x-icon name="plus" class="h-7 w-7" />
                    </a>
                </div>
            @endif

            @php $aktif = request()->routeIs($item['match']); @endphp
            <a href="{{ $item['route'] ? route($item['route']) : '#' }}"
               class="flex min-h-12 flex-col items-center justify-center gap-0.5 text-xs font-semibold {{ $aktif ? 'text-tua' : 'text-muted' }}">
                <x-icon :name="$item['icon']" class="h-6 w-6" />
                {{ $item['label'] }}
                <span class="h-1 w-1 rounded-full {{ $aktif ? 'bg-tua' : 'bg-transparent' }}"></span>
            </a>
        @endforeach
    </div>
</nav>
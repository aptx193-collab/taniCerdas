@php
    $admin = auth()->user()->adalahAdmin();
    $menu = config($admin ? 'menu.admin' : 'menu.utama');
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-garis bg-kertas/95 backdrop-blur lg:hidden print:hidden" aria-label="Menu utama">
    <div class="mx-auto grid max-w-lg {{ $admin ? 'grid-cols-4' : 'grid-cols-5' }} items-end px-2 pb-2 pt-1">
        @foreach ($menu as $item)
            @if (! $admin && $loop->index === 2)
                <div class="flex justify-center">
                    <a href="{{ route('catat.index') }}" aria-label="Catat biaya"
                       class="-mt-7 flex h-14 w-14 items-center justify-center rounded-full bg-padi text-tua ring-4 ring-kertas">
                        <x-icon name="plus" class="h-7 w-7" />
                    </a>
                </div>
            @endif

            @if ($item['route'])
                @php $aktif = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex min-h-12 flex-col items-center justify-center gap-0.5 text-xs font-semibold {{ $aktif ? 'text-tua' : 'text-muted' }}">
                    <x-icon :name="$item['icon']" class="h-6 w-6" />
                    {{ $item['label'] }}
                    <span class="h-1 w-1 rounded-full {{ $aktif ? 'bg-tua' : 'bg-transparent' }}"></span>
                </a>
            @else
                <span aria-disabled="true" class="flex min-h-12 flex-col items-center justify-center gap-0.5 text-xs font-semibold text-muted/60">
                    <x-icon :name="$item['icon']" class="h-6 w-6" />
                    {{ $item['label'] }}
                    <span class="text-[10px] leading-none">segera</span>
                </span>
            @endif
        @endforeach
    </div>
</nav>
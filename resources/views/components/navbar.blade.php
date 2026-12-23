@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
        ['label' => 'Berita', 'route' => 'posts.index', 'pattern' => 'posts.*'],
        ['label' => 'Program Studi', 'route' => 'programs.index', 'pattern' => 'programs.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'pattern' => 'facilities.*'],
        ['label' => 'Riset & Publikasi', 'route' => 'research.index', 'pattern' => 'research.*'],
    ];
@endphp

<header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="container-page h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-3 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
            <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.75"/>
                    <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(-24 12 12)" stroke="#38BDF8" stroke-width="1.75"/>
                    <circle cx="12" cy="12" r="2" fill="currentColor"/>
                </svg>
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-md text-light-primary leading-tight">ITAS 3</span>
                <span class="font-label text-label-sm text-light-on-surface-variant hidden sm:block">Institut Teknologi Alam Semesta 3</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="font-label text-label-lg py-1 transition-colors duration-state-change {{ $active ? 'text-light-primary border-b-2 border-accent' : 'text-light-on-surface-variant hover:text-light-primary' }}"
                   @if($active) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a href="{{ Route::has('login') ? route('login') : '#' }}"
               class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">admin_panel_settings</span>
                <span>Masuk Admin</span>
            </a>
            <button type="button"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change"
                    aria-label="Buka menu navigasi"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    @click="open = !open">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden border-t border-light-outline-variant bg-light-surface" x-show="open" x-cloak x-transition.origin.top.duration.150ms @click.outside="open = false">
        <nav class="container-page py-gutter-md flex flex-col gap-gutter-sm" aria-label="Navigasi mobile">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ $active ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}"
                   @if($active) aria-current="page" @endif
                   @click="open = false">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ Route::has('login') ? route('login') : '#' }}"
               class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">admin_panel_settings</span>
                <span>Masuk Admin</span>
            </a>
        </nav>
    </div>
</header>

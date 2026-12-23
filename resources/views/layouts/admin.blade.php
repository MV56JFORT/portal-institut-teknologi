<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — ITAS 3 Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
<div class="min-h-screen flex flex-col lg:flex-row" x-data="{ sidebarOpen: false }">

    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 lg:hidden" aria-hidden="true">
        <div class="absolute inset-0 bg-light-on-surface/40" @click="sidebarOpen = false"></div>
    </div>

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-light-primary text-light-on-primary border-r border-light-outline-variant flex flex-col justify-between transform transition-transform duration-200 lg:static lg:translate-x-0 lg:min-h-screen lg:shrink-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
        <div class="p-gutter-lg flex flex-col gap-gutter-xl">
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.75"/>
                            <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(-24 12 12)" stroke="currentColor" stroke-width="1.75"/>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-light-on-primary leading-tight">ITAS 3 Admin</span>
                        <span class="font-label text-label-sm text-light-primary-container">Panel Akademik</span>
                    </div>
                </a>
                <button type="button" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded text-light-primary-container hover:bg-light-on-primary/10" @click="sidebarOpen = false" aria-label="Tutup menu">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>

            @php
                $navLink = function (string $route, string $pattern, string $icon, string $label) {
                    $active = request()->routeIs($pattern);
                    $classes = $active
                        ? 'flex items-center gap-3 px-3 py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg'
                        : 'flex items-center gap-3 px-3 py-2.5 rounded text-light-primary-container hover:bg-light-on-primary/10 font-label text-label-lg transition-colors duration-state-change';
                    $url = route($route);
                    $current = $active ? ' aria-current="page"' : '';
                    return '<a href="'.$url.'" class="'.$classes.'"'.$current.'><span class="material-symbols-outlined text-[20px]" aria-hidden="true">'.$icon.'</span><span>'.$label.'</span></a>';
                };
            @endphp

            <nav aria-label="Menu Admin" class="flex flex-col gap-gutter-xs">
                {!! $navLink('admin.dashboard', 'admin.dashboard', 'dashboard', 'Dashboard') !!}
                {!! $navLink('admin.posts.index', 'admin.posts.*', 'newspaper', 'Berita & Pengumuman') !!}
                {!! $navLink('admin.researchers.index', 'admin.researchers.*', 'groups', 'Peneliti') !!}
                {!! $navLink('admin.publications.index', 'admin.publications.*', 'article', 'Publikasi') !!}
                @if(auth()->user()?->isAdmin())
                    {!! $navLink('admin.study-programs.index', 'admin.study-programs.*', 'school', 'Program Studi') !!}
                    {!! $navLink('admin.facilities.index', 'admin.facilities.*', 'domain', 'Fasilitas') !!}
                    {!! $navLink('admin.users.index', 'admin.users.*', 'manage_accounts', 'Manajemen Pengguna') !!}
                @endif
            </nav>
        </div>

        <div class="p-gutter-lg border-t border-light-on-primary/15">
            <div class="mb-gutter-md px-3">
                <p class="font-label text-label-md text-light-on-primary truncate">{{ auth()->user()->name }}</p>
                <p class="font-body text-body-sm text-light-primary-container truncate">{{ ucfirst(auth()->user()->role) }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded text-light-primary-container hover:bg-light-on-primary/10 font-label text-label-lg transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-light-surface border-b border-light-outline-variant px-gutter-md lg:px-gutter-xl h-16 flex items-center justify-between gap-gutter-md sticky top-0 z-20">
            <div class="flex items-center gap-gutter-sm">
                <button type="button" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low" @click="sidebarOpen = true" aria-label="Buka menu admin">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                </button>
                <p class="font-headline text-title-lg text-light-primary">@yield('page-title', 'Dashboard Admin')</p>
            </div>
            <div class="flex items-center gap-gutter-sm">
                <span class="hidden sm:inline font-body text-body-sm text-light-on-surface-variant">{{ auth()->user()->name }} • {{ ucfirst(auth()->user()->role) }}</span>
                <div class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md">
                    {{ collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn($p) => mb_strtoupper(mb_substr($p,0,1)))->implode('') }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-gutter-md lg:p-gutter-xl">
            @if (session('success'))
                <div class="mb-gutter-lg rounded-md border border-success/20 bg-success-tint px-gutter-md py-3 text-success flex items-start gap-2">
                    <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                    <p class="font-body text-body-sm">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-gutter-lg rounded-md border border-light-error/20 bg-light-error-container px-gutter-md py-3 text-light-on-error-container flex items-start gap-2">
                    <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
                    <p class="font-body text-body-sm">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>

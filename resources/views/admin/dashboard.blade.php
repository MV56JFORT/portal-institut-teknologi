@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="flex flex-col gap-gutter-xl">
    <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-secondary">Portal Admin</span>
        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Dashboard</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Selamat datang, <span class="font-semibold text-light-on-surface">{{ auth()->user()->name }}</span>. Berikut ringkasan konten portal.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg">
        <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
            <div class="w-12 h-12 rounded bg-accent-tint text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">newspaper</span>
            </div>
            <div class="flex flex-col gap-1">
                <p class="font-label text-label-md text-light-on-surface-variant">Berita & Pengumuman</p>
                <p class="font-headline text-headline-lg text-light-primary">{{ $stats['posts'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Total post</p>
            </div>
        </div>

        <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
            <div class="w-12 h-12 rounded bg-accent-tint text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">groups</span>
            </div>
            <div class="flex flex-col gap-1">
                <p class="font-label text-label-md text-light-on-surface-variant">Dosen / Peneliti</p>
                <p class="font-headline text-headline-lg text-light-primary">{{ $stats['researchers'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Total peneliti</p>
            </div>
        </div>

        <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
            <div class="w-12 h-12 rounded bg-accent-tint text-accent flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">science</span>
            </div>
            <div class="flex flex-col gap-1">
                <p class="font-label text-label-md text-light-on-surface-variant">Publikasi Riset</p>
                <p class="font-headline text-headline-lg text-light-primary">{{ $stats['publications'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Total publikasi ilmiah</p>
            </div>
        </div>
    </div>

    <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-[22px] text-accent" aria-hidden="true">info</span>
            <h2 class="font-headline text-title-lg text-light-primary">Informasi Akses</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md font-body text-body-md text-light-on-surface-variant">
            <p>Anda masuk sebagai <span class="font-semibold text-light-on-surface">{{ ucfirst(auth()->user()->role) }}</span> ({{ auth()->user()->email }}).</p>
            <p>Gunakan menu di samping untuk mengelola konten portal. Akses menu dibatasi sesuai peran Anda.</p>
        </div>
    </div>
</div>
@endsection

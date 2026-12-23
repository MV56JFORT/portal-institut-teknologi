@extends('layouts.app')

@section('title', $post->title)

@section('content')
    @php
        $isAnnouncement = ($post->category ?? '') === 'pengumuman';
        $badgeClass = $isAnnouncement ? 'bg-warning-tint text-warning' : 'bg-light-primary-container text-light-on-primary-container';
        $badgeLabel = $isAnnouncement ? 'Pengumuman' : 'Berita Kampus';
        $date = $post->published_at ? \Carbon\Carbon::parse($post->published_at)->translatedFormat('d F Y') : '-';
        $thumb = $post->thumbnail;
        $image = $thumb
            ? (\Illuminate\Support\Str::startsWith($thumb, ['http://', 'https://', '/']) ? $thumb : \Illuminate\Support\Facades\Storage::disk('public')->url($thumb))
            : 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=70';
    @endphp

    <section class="bg-light-surface-container-low">
        <div class="container-page py-10 flex flex-col gap-gutter-lg">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('posts.index') }}" class="hover:text-light-primary transition-colors duration-state-change">Berita &amp; Pengumuman</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-light-primary font-label text-label-md line-clamp-1">Artikel</span>
            </nav>

            <article class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
                <div class="aspect-[16/7] bg-light-surface-container overflow-hidden">
                    <img src="{{ $image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                </div>

                <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-md border-b border-light-surface-container pb-gutter-lg">
                        <div class="flex flex-wrap items-center gap-gutter-md">
                            <span class="px-3 py-1 rounded-full {{ $badgeClass }} font-label text-label-md">{{ $badgeLabel }}</span>
                            <span class="font-body text-body-sm text-light-outline">{{ $date }}{{ !empty($post->author) ? ' • ' . $post->author : '' }}</span>
                        </div>
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $post->title }}
                        </h1>
                        @if(!empty($post->excerpt))
                            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">{{ $post->excerpt }}</p>
                        @endif
                    </header>

                    <div class="flex flex-col gap-gutter-md max-w-prose">
                        @foreach (preg_split("/\n\s*\n/", trim($post->content ?? '')) as $paragraph)
                            @if(trim($paragraph) !== '')
                                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>

                    <footer class="pt-gutter-lg border-t border-light-surface-container flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                        <a href="{{ route('posts.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change w-fit">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Berita &amp; Pengumuman</span>
                        </a>
                        <span class="font-body text-body-sm text-light-outline">Kategori: <span class="capitalize text-light-on-surface-variant">{{ $post->category }}</span></span>
                    </footer>
                </div>
            </article>

            @if($related->count() > 0)
                <div class="flex flex-col gap-gutter-lg pt-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-primary">Artikel Lainnya</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                        @foreach ($related as $item)
                            <x-post-card :post="$item" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

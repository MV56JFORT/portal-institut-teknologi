@props(['post'])
@php
    $isAnnouncement = ($post->category ?? '') === 'pengumuman';
    $badgeClass = $isAnnouncement ? 'bg-warning-tint text-warning' : 'bg-light-primary-container text-light-on-primary-container';
    $badgeLabel = $isAnnouncement ? 'Pengumuman' : 'Berita';
    $date = $post->published_at ? \Carbon\Carbon::parse($post->published_at)->translatedFormat('d M Y') : '-';
    $thumb = $post->thumbnail;
    $image = $thumb
        ? (\Illuminate\Support\Str::startsWith($thumb, ['http://', 'https://', '/']) ? $thumb : \Illuminate\Support\Facades\Storage::disk('public')->url($thumb))
        : 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=70';
@endphp

<a href="{{ route('posts.show', $post->slug) }}" class="group h-full bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-accent transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
    <div class="aspect-[16/10] overflow-hidden bg-light-surface-container">
        <img src="{{ $image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-surface-enter" loading="lazy">
    </div>
    <div class="p-gutter-lg flex-1 flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $badgeClass }} font-label text-label-sm">{{ $badgeLabel }}</span>
            <span class="font-body text-body-sm text-light-outline">{{ $date }}</span>
        </div>
        <h3 class="font-headline text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change">{{ $post->title }}</h3>
        @if(!empty($post->excerpt))
            <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2">{{ $post->excerpt }}</p>
        @endif
    </div>
</a>

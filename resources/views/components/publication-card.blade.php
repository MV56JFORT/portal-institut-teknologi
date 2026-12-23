@props(['publication', 'compact' => false])
@php
    $typeStyles = [
        'jurnal' => 'bg-light-primary-container text-light-on-primary-container',
        'prosiding' => 'bg-light-secondary-container text-light-on-secondary-container',
        'buku' => 'bg-accent-tint text-light-secondary',
        'hki' => 'bg-success-tint text-success',
    ];
    $type = strtolower($publication->type ?? 'jurnal');
    $badgeClass = $typeStyles[$type] ?? $typeStyles['jurnal'];
    $typeLabel = ucfirst($type);
@endphp

<article class="h-full bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-accent transition-colors duration-state-change">
    <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center px-3 py-1 rounded-full {{ $badgeClass }} font-label text-label-md">{{ $typeLabel }}</span>
            <span class="font-mono text-mono-sm text-light-outline tabular-nums">{{ $publication->year }}</span>
        </div>
        <h3 class="font-headline text-title-lg text-light-on-surface">
            <a href="{{ route('research.show', $publication->slug) }}" class="hover:text-light-secondary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent rounded">
                {{ $publication->title }}
            </a>
        </h3>
        <p class="font-body text-body-sm text-light-on-surface-variant">
            <span class="text-light-on-surface font-medium">{{ $publication->researcher->name ?? 'Peneliti' }}</span>
            @if(!empty($publication->journal_name))
                <span class="text-light-outline"> • </span><span>{{ $publication->journal_name }}</span>
            @endif
        </p>
        @if(!$compact && !empty($publication->abstract))
            <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2 mt-1">{{ $publication->abstract }}</p>
        @endif
    </div>
    <div class="pt-gutter-md border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $publication->researcher->expertise ?? 'Riset & Pengembangan' }}</span>
        <a href="{{ route('research.show', $publication->slug) }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:text-light-primary transition-colors duration-state-change">
            <span>Baca Detail</span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>

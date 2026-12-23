@props(['eyebrow' => null, 'title', 'subtitle' => null, 'href' => null, 'linkText' => null, 'dark' => false])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        @if($eyebrow)
            <span class="font-label text-label-md {{ $dark ? 'text-light-secondary-container' : 'text-light-secondary' }}">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg {{ $dark ? 'text-light-on-primary' : 'text-light-primary' }}">{{ $title }}</h2>
        @if($subtitle)
            <p class="font-body text-body-md {{ $dark ? 'text-light-primary-container' : 'text-light-on-surface-variant' }} max-w-prose mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    @if($href && $linkText)
        <a href="{{ $href }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg {{ $dark ? 'text-light-secondary-container hover:text-light-on-primary' : 'text-light-secondary hover:text-light-primary' }} transition-colors duration-state-change shrink-0">
            <span>{{ $linkText }}</span>
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>

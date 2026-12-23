@extends('layouts.app')

@section('title', 'Fasilitas Kampus')

@section('content')
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-10 flex flex-col gap-gutter-md">
            <span class="font-label text-label-md text-light-secondary">Infrastruktur Riset</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Fasilitas &amp; Laboratorium</h1>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                Fasilitas kampus ITAS 3 mendukung kegiatan pembelajaran, eksperimen, dan riset kolaboratif yang berstandar nasional maupun internasional.
            </p>
        </div>
    </section>

    <section class="bg-light-surface-container-low">
        <div class="container-page py-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    @php
                        $img = $facility->image;
                        $imgUrl = $img ? (\Illuminate\Support\Str::startsWith($img, ['http://','https://','/']) ? $img : \Illuminate\Support\Facades\Storage::disk('public')->url($img)) : null;
                    @endphp
                    <article class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-accent transition-colors duration-state-change">
                        <div class="aspect-[16/9] bg-light-surface-container overflow-hidden">
                            @if($imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $facility->name }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-light-outline">
                                    <span class="material-symbols-outlined text-[48px]" aria-hidden="true">apartment</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                            <div class="flex items-start gap-gutter-md">
                                <div class="w-10 h-10 rounded bg-accent-tint text-accent flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">apartment</span>
                                </div>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h2 class="font-headline text-title-lg text-light-on-surface">{{ $facility->name }}</h2>
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
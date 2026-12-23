@extends('layouts.app')

@section('title', $publication->title)

@section('content')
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

    <section class="bg-light-surface-container-low">
        <div class="container-page py-10 flex flex-col gap-gutter-lg">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('research.index') }}" class="hover:text-light-primary transition-colors duration-state-change">Riset &amp; Publikasi</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-light-primary font-label text-label-md line-clamp-1">Detail Publikasi</span>
            </nav>

            <article class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
                <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-xl">
                    <header class="flex flex-col gap-gutter-md border-b border-light-surface-container pb-gutter-lg">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="inline-flex items-center px-3 py-1 rounded-full {{ $badgeClass }} font-label text-label-md">{{ $typeLabel }}</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface font-mono text-mono-sm">{{ $publication->year }}</span>
                        </div>
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $publication->title }}
                        </h1>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            {{ $publication->journal_name ?? 'Publikasi akademik ITAS 3' }}
                        </p>
                    </header>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                            <section class="flex flex-col gap-gutter-sm">
                                <h2 class="font-headline text-title-lg text-light-primary">Abstrak</h2>
                                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $publication->abstract }}</p>
                            </section>

                            <section class="flex flex-col gap-gutter-sm">
                                <h2 class="font-headline text-title-lg text-light-primary">Metadata Publikasi</h2>
                                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                                    <div class="px-gutter-md py-3 flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-gutter-md">
                                        <span class="font-label text-label-md text-light-on-surface-variant sm:w-40 shrink-0">Jenis</span>
                                        <span class="font-body text-body-md text-light-on-surface">{{ $typeLabel }}</span>
                                    </div>
                                    <div class="px-gutter-md py-3 flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-gutter-md">
                                        <span class="font-label text-label-md text-light-on-surface-variant sm:w-40 shrink-0">Jurnal / Penerbit</span>
                                        <span class="font-body text-body-md text-light-on-surface">{{ $publication->journal_name ?? '-' }}</span>
                                    </div>
                                    <div class="px-gutter-md py-3 flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-gutter-md">
                                        <span class="font-label text-label-md text-light-on-surface-variant sm:w-40 shrink-0">Tahun</span>
                                        <span class="font-mono text-mono-sm text-light-on-surface">{{ $publication->year }}</span>
                                    </div>
                                    <div class="px-gutter-md py-3 flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-gutter-md">
                                        <span class="font-label text-label-md text-light-on-surface-variant sm:w-40 shrink-0">DOI / Tautan</span>
                                        @if(!empty($publication->doi_url))
                                            <a href="{{ $publication->doi_url }}" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-light-secondary hover:text-light-primary underline underline-offset-2 break-all inline-flex items-center gap-1">
                                                <span>{{ $publication->doi_url }}</span>
                                                <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">open_in_new</span>
                                            </a>
                                        @else
                                            <span class="font-body text-body-md text-light-on-surface-variant">-</span>
                                        @endif
                                    </div>
                                </div>
                            </section>
                        </div>

                        <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                            <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                                <h2 class="font-headline text-title-md text-light-primary">Penulis / Peneliti</h2>
                                <div class="flex items-center gap-gutter-md">
                                    <div class="w-16 h-16 rounded-full overflow-hidden bg-light-surface border border-light-outline-variant shrink-0">
                                        @if(!empty($publication->researcher->photo))
                                            <img src="{{ $publication->researcher->photo }}" alt="{{ $publication->researcher->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-light-primary font-headline text-title-md bg-light-primary-container">
                                                {{ collect(explode(' ', $publication->researcher->name ?? 'P'))->filter()->take(2)->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-headline text-title-md text-light-on-surface leading-snug">{{ $publication->researcher->name ?? '-' }}</p>
                                        <p class="font-mono text-mono-sm text-light-outline mt-1">NIDN {{ $publication->researcher->nidn ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-gutter-sm">
                                    <div>
                                        <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider mb-1">Bidang keahlian</p>
                                        <p class="font-body text-body-sm text-light-on-surface">{{ $publication->researcher->expertise ?? '-' }}</p>
                                    </div>
                                    @if(!empty($publication->researcher->email))
                                        <div>
                                            <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider mb-1">Email</p>
                                            <p class="font-body text-body-sm text-light-secondary break-all">{{ $publication->researcher->email }}</p>
                                        </div>
                                    @endif
                                    @if(!empty($publication->researcher->bio))
                                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $publication->researcher->bio }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('research.index', ['q' => $publication->researcher->name ?? '', 'tab' => 'publikasi']) }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:text-light-primary transition-colors duration-state-change">
                                    <span>Lihat publikasi lainnya</span>
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </aside>
                    </div>

                    <footer class="pt-gutter-lg border-t border-light-surface-container">
                        <a href="{{ route('research.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change w-fit">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar</span>
                        </a>
                    </footer>
                </div>
            </article>

            @if($related->count() > 0)
                <div class="flex flex-col gap-gutter-lg pt-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-primary">Publikasi Terkait</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                        @foreach ($related as $item)
                            <x-publication-card :publication="$item" :compact="true" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

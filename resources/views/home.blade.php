@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-light-surface border-b border-light-outline-variant" x-data="{ active: 0, total: {{ count($heroSlides) }} }">
        <div class="container-page py-12 lg:py-section">
            <div class="relative">
                @foreach ($heroSlides as $index => $slide)
                    <div x-show="active === {{ $index }}" x-cloak @if($index === 0) style="display:block" @endif x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                        <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                            <div class="inline-flex w-fit items-center gap-gutter-sm px-3 py-1 rounded-full bg-accent-tint text-light-primary">
                                <span class="material-symbols-outlined text-[20px] text-accent" aria-hidden="true">public</span>
                                <span class="font-label text-label-md">{{ $slide['eyebrow'] }}</span>
                            </div>
                            <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-primary text-balance">
                                {{ $slide['title'] }}
                            </h1>
                            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                                {{ $slide['description'] }}
                            </p>
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-md pt-gutter-xs">
                                <a href="{{ $slide['primary']['url'] }}"
                                   class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $slide['primary']['icon'] }}</span>
                                    <span>{{ $slide['primary']['label'] }}</span>
                                </a>
                                <a href="{{ $slide['secondary']['url'] }}"
                                   class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                    <span>{{ $slide['secondary']['label'] }}</span>
                                </a>
                            </div>
                        </div>
                        <div class="lg:col-span-6">
                            <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                                <img src="{{ $slide['image'] }}" alt="Kampus Institut Teknologi Alam Semesta 3" class="w-full h-64 sm:h-80 lg:h-[420px] object-cover" @if($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if(count($heroSlides) > 1)
                    <div class="mt-gutter-lg flex items-center justify-between gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm" aria-label="Indikator slide">
                            @foreach ($heroSlides as $index => $slide)
                                <button type="button" class="h-2.5 rounded-full transition-all duration-state-change" :class="active === {{ $index }} ? 'w-8 bg-light-primary' : 'w-2.5 bg-light-outline-variant hover:bg-light-outline'" @click="active = {{ $index }}" aria-label="Slide {{ $index + 1 }}" :aria-current="active === {{ $index }} ? 'true' : 'false'"></button>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-gutter-sm">
                            <button type="button" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change" @click="active = (active - 1 + total) % total" aria-label="Slide sebelumnya">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                            </button>
                            <button type="button" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change" @click="active = (active + 1) % total" aria-label="Slide berikutnya">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Sambutan Rektor --}}
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="container-page py-12 lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4 flex justify-center lg:justify-start">
                <div class="w-64 sm:w-72 lg:w-full max-w-sm rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface">
                    <img src="{{ asset('images/rektor_portrait.jpg') }}" alt="Prof. Dr. Ir. Dharmawan Wijaya, Rektor ITAS 3" class="w-full aspect-[3/4] object-cover" loading="lazy">
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Sambutan Rektor</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                    Membangun Ekosistem Ilmiah yang Terbuka dan Berdampak Nyata
                </h2>
                <blockquote class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    “Di Institut Teknologi Alam Semesta 3, setiap gagasan riset lahir dari keingintahuan mendalam terhadap semesta dan kepedulian pada persoalan masyarakat. Melalui keterbukaan publikasi ilmiah dan kolaborasi lintas disiplin, kami menyiapkan ilmuwan serta insinyur yang siap menjawab tantangan global.”
                </blockquote>
                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-xs">
                    <p class="font-headline text-title-md text-light-primary">Prof. Dr. Ir. Dharmawan Wijaya, M.Sc.</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Rektor Institut Teknologi Alam Semesta 3</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Sorotan Riset & Publikasi Terbaru --}}
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-12 lg:py-section flex flex-col gap-gutter-xl">
            <x-section-heading
                eyebrow="Repositori Akademik"
                title="Sorotan Riset & Publikasi Terbaru"
                :href="route('research.index')"
                link-text="Lihat Semua Publikasi" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($latestPublications as $publication)
                    <x-publication-card :publication="$publication" :compact="true" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="container-page py-12 lg:py-section flex flex-col gap-gutter-xl">
            <x-section-heading
                eyebrow="Kabar Kampus"
                title="Berita & Pengumuman"
                :href="route('posts.index')"
                link-text="Semua Berita" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($latestPosts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="bg-light-primary text-light-on-primary">
        <div class="container-page py-12 lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="w-12 h-12 rounded bg-light-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[28px] text-light-on-secondary" aria-hidden="true">visibility</span>
                </div>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary">Visi Institut</h2>
                <p class="font-body text-body-lg text-light-primary-container max-w-prose">
                    Menjadi institut teknologi riset terkemuka di Asia Tenggara yang unggul dalam pengembangan sains komputasi, rekayasa kedirgantaraan, dan teknologi berkelanjutan pada tahun 2035.
                </p>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h3 class="font-headline text-headline-md text-light-on-primary">Misi Utama</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex flex-col gap-gutter-sm">
                        <span class="material-symbols-outlined text-[28px] text-light-secondary-container" aria-hidden="true">school</span>
                        <p class="font-body text-body-md text-light-on-primary">Menyelenggarakan pendidikan tinggi teknologi berbasis riset yang adaptif terhadap perkembangan global.</p>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex flex-col gap-gutter-sm">
                        <span class="material-symbols-outlined text-[28px] text-light-secondary-container" aria-hidden="true">biotech</span>
                        <p class="font-body text-body-md text-light-on-primary">Menghasilkan publikasi ilmiah bereputasi internasional dan hak kekayaan intelektual yang aplikatif.</p>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex flex-col gap-gutter-sm">
                        <span class="material-symbols-outlined text-[28px] text-light-secondary-container" aria-hidden="true">handshake</span>
                        <p class="font-body text-body-md text-light-on-primary">Memperkuat kemitraan strategis antara akademisi, industri teknologi, dan lembaga riset nasional.</p>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex flex-col gap-gutter-sm">
                        <span class="material-symbols-outlined text-[28px] text-light-secondary-container" aria-hidden="true">eco</span>
                        <p class="font-body text-body-md text-light-on-primary">Mengembangkan solusi teknologi hijau dan sistem cerdas untuk kesejahteraan masyarakat luas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-12 lg:py-section flex flex-col gap-gutter-xl">
            <x-section-heading
                eyebrow="Pendidikan Unggulan"
                title="Program Studi"
                subtitle="Pilihan program studi yang dirancang untuk menghasilkan lulusan kompeten, adaptif, dan siap berkontribusi di bidang teknologi."
                :href="route('programs.index')"
                link-text="Lihat Semua Program Studi" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($featuredPrograms as $program)
                    <div class="p-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-low flex flex-col justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex w-fit px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $program->degree }}</span>
                                <span class="inline-flex items-center px-3 py-0.5 rounded-full {{ str_contains(strtolower($program->accreditation ?? ''), 'unggul') || $program->accreditation === 'A' ? 'bg-success-tint text-success' : 'bg-accent-tint text-light-secondary' }} font-label text-label-md">Akreditasi {{ $program->accreditation }}</span>
                            </div>
                            <h3 class="font-headline text-headline-md text-light-on-surface">{{ $program->name }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="bg-light-surface-container-low">
        <div class="container-page py-12 lg:py-section flex flex-col gap-gutter-xl">
            <x-section-heading
                eyebrow="Infrastruktur Riset"
                title="Laboratorium & Fasilitas Kampus"
                :href="route('facilities.index')"
                link-text="Lihat Semua Fasilitas" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($featuredFacilities as $facility)
                    <div class="p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant flex items-start gap-gutter-md">
                        <div class="w-11 h-11 rounded bg-accent-tint text-accent flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $facility->icon ?? 'apartment' }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-title-md text-light-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

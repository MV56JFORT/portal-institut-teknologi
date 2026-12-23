@extends('layouts.app')

@section('title', 'Profil Institut')

@section('content')
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-10 flex flex-col gap-gutter-md">
            <span class="font-label text-label-md text-light-secondary">Tentang Kami</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Profil Institut</h1>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                Institut Teknologi Alam Semesta 3 adalah perguruan tinggi teknologi yang berfokus pada pendidikan berkualitas, riset berdampak, dan inovasi untuk masyarakat.
            </p>
        </div>
    </section>

    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="container-page py-12 lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-5">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface">
                    <img src="{{ asset('images/hero_campus.jpg') }}" alt="Kampus Institut Teknologi Alam Semesta 3" class="w-full h-72 lg:h-[380px] object-cover">
                </div>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md text-light-primary">Tentang ITAS 3</h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Institut Teknologi Alam Semesta 3 (ITAS 3) hadir sebagai institusi pendidikan tinggi yang mengintegrasikan sains, teknologi, dan nilai kemanusiaan. Kami menyelenggarakan pendidikan di bidang komputasi, dirgantara, Internet of Things, dan sains data dengan ekosistem riset yang terbuka.
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    Melalui kolaborasi dengan industri dan lembaga riset nasional, ITAS 3 mendorong lahirnya publikasi ilmiah, inovasi terapan, serta lulusan yang siap berkontribusi pada tantangan global.
                </p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-md pt-gutter-sm">
                    <div class="p-gutter-md rounded-md bg-light-surface border border-light-outline-variant">
                        <p class="font-headline text-headline-md text-light-primary">4</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Program Studi</p>
                    </div>
                    <div class="p-gutter-md rounded-md bg-light-surface border border-light-outline-variant">
                        <p class="font-headline text-headline-md text-light-primary">25+</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Dosen Peneliti</p>
                    </div>
                    <div class="p-gutter-md rounded-md bg-light-surface border border-light-outline-variant">
                        <p class="font-headline text-headline-md text-light-primary">100+</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Publikasi Ilmiah</p>
                    </div>
                    <div class="p-gutter-md rounded-md bg-light-surface border border-light-outline-variant">
                        <p class="font-headline text-headline-md text-light-primary">15+</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Mitra Riset</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-primary text-light-on-primary">
        <div class="container-page py-12 lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="w-12 h-12 rounded bg-light-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[28px] text-light-on-secondary" aria-hidden="true">visibility</span>
                </div>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary">Visi</h2>
                <p class="font-body text-body-lg text-light-primary-container max-w-prose">
                    Menjadi institut teknologi riset terkemuka di Asia Tenggara yang unggul dalam pengembangan sains komputasi, rekayasa kedirgantaraan, dan teknologi berkelanjutan pada tahun 2035.
                </p>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h3 class="font-headline text-headline-md text-light-on-primary">Misi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex gap-gutter-sm">
                        <span class="material-symbols-outlined text-[24px] text-light-secondary-container shrink-0" aria-hidden="true">school</span>
                        <p class="font-body text-body-md text-light-on-primary">Menyelenggarakan pendidikan tinggi teknologi berbasis riset yang adaptif terhadap perkembangan global.</p>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex gap-gutter-sm">
                        <span class="material-symbols-outlined text-[24px] text-light-secondary-container shrink-0" aria-hidden="true">biotech</span>
                        <p class="font-body text-body-md text-light-on-primary">Menghasilkan publikasi ilmiah bereputasi internasional dan hak kekayaan intelektual yang aplikatif.</p>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex gap-gutter-sm">
                        <span class="material-symbols-outlined text-[24px] text-light-secondary-container shrink-0" aria-hidden="true">handshake</span>
                        <p class="font-body text-body-md text-light-on-primary">Memperkuat kemitraan strategis antara akademisi, industri teknologi, dan lembaga riset nasional.</p>
                    </div>
                    <div class="p-gutter-lg rounded-md bg-light-on-primary/10 border border-light-on-primary/20 flex gap-gutter-sm">
                        <span class="material-symbols-outlined text-[24px] text-light-secondary-container shrink-0" aria-hidden="true">eco</span>
                        <p class="font-body text-body-md text-light-on-primary">Mengembangkan solusi teknologi hijau dan sistem cerdas untuk kesejahteraan masyarakat luas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

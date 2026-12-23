@extends('layouts.app')

@section('title', 'Berita & Pengumuman')

@section('content')
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-10 flex flex-col gap-gutter-md">
            <span class="font-label text-label-md text-light-secondary">Informasi Kampus</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Berita &amp; Pengumuman</h1>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                Perkembangan terbaru kegiatan akademik, capaian riset mahasiswa dan dosen, serta pengumuman resmi Institut Teknologi Alam Semesta 3.
            </p>
        </div>
    </section>

    <section class="bg-light-surface-container-low">
        <div class="container-page py-10 flex flex-col gap-gutter-xl">
            {{-- Filter Tabs --}}
            <div class="flex items-center gap-gutter-lg border-b border-light-outline-variant overflow-x-auto">
                @php
                    $tabs = [
                        'semua' => 'Semua',
                        'berita' => 'Berita',
                        'pengumuman' => 'Pengumuman',
                    ];
                @endphp
                @foreach ($tabs as $key => $label)
                    @php $isActive = $activeCategory === $key; @endphp
                    <a href="{{ route('posts.index', $key === 'semua' ? [] : ['kategori' => $key]) }}"
                       class="pb-3 border-b-2 font-label text-label-lg whitespace-nowrap transition-colors duration-state-change {{ $isActive ? 'border-accent text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary' }}"
                       @if($isActive) aria-current="page" @endif>
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>

                <div class="pt-gutter-md">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-outline mb-gutter-sm block" aria-hidden="true">article</span>
                    <p class="font-headline text-title-md text-light-primary mb-1">Belum ada artikel</p>
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada konten untuk kategori ini. Silakan lihat kategori lainnya.</p>
                </div>
            @endif
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Riset & Publikasi')

@section('content')
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-10 flex flex-col gap-gutter-md">
            <span class="font-label text-label-md text-light-secondary">Repositori Akademik</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Riset &amp; Publikasi Dosen</h1>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                Telusuri karya ilmiah, publikasi, dan direktori peneliti Institut Teknologi Alam Semesta 3. Gunakan pencarian dan filter untuk menemukan riset yang relevan.
            </p>
        </div>
    </section>

    <section class="bg-light-surface-container-low" x-data="{ tab: @js($tab) }">
        <div class="container-page py-10 flex flex-col gap-gutter-xl">

            {{-- Form Pencarian & Filter --}}
            <form method="GET" action="{{ route('research.index') }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                <input type="hidden" name="tab" :value="tab">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                    <div class="md:col-span-5 flex flex-col gap-1.5">
                        <label for="q" class="font-label text-label-md text-light-on-surface">Cari publikasi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                            <input id="q" name="q" type="text" value="{{ $q }}" placeholder="Judul, nama dosen, atau kata kunci abstrak..."
                                   class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>
                    <div class="md:col-span-3 flex flex-col gap-1.5">
                        <label for="tahun" class="font-label text-label-md text-light-on-surface">Tahun</label>
                        <select id="tahun" name="tahun" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                            <option value="">Semua tahun</option>
                            @foreach ($years as $y)
                                <option value="{{ $y }}" @selected((string)$year === (string)$y)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 flex flex-col gap-1.5">
                        <label for="jenis" class="font-label text-label-md text-light-on-surface">Jenis</label>
                        <select id="jenis" name="jenis" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                            <option value="">Semua jenis</option>
                            <option value="jurnal" @selected($type === 'jurnal')>Jurnal</option>
                            <option value="prosiding" @selected($type === 'prosiding')>Prosiding</option>
                            <option value="buku" @selected($type === 'buku')>Buku</option>
                            <option value="hki" @selected($type === 'hki')>HKI</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-gutter-sm">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                            <span>Cari</span>
                        </button>
                    </div>
                </div>
                @if($q !== '' || $year !== '' || $type !== '')
                    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs text-body-sm">
                        <span class="font-label text-label-md text-light-on-surface-variant">Filter aktif:</span>
                        @if($q !== '') <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">Kata kunci: "{{ $q }}"</span> @endif
                        @if($year !== '') <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">Tahun: {{ $year }}</span> @endif
                        @if($type !== '') <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">Jenis: {{ ucfirst($type) }}</span> @endif
                        <a href="{{ route('research.index', ['tab' => $tab]) }}" class="font-label text-label-md text-light-secondary hover:text-light-primary underline underline-offset-2">Reset filter</a>
                    </div>
                @endif
            </form>

            {{-- Tabs --}}
            <div class="flex items-center gap-gutter-lg border-b border-light-outline-variant">
                <button type="button" @click="tab = 'publikasi'"
                        :class="tab === 'publikasi' ? 'border-accent text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary'"
                        class="pb-3 border-b-2 font-label text-label-lg transition-colors duration-state-change inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">article</span>
                    <span>Daftar Publikasi</span>
                    <span class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">{{ $publications->total() }}</span>
                </button>
                <button type="button" @click="tab = 'peneliti'"
                        :class="tab === 'peneliti' ? 'border-accent text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary'"
                        class="pb-3 border-b-2 font-label text-label-lg transition-colors duration-state-change inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">group</span>
                    <span>Direktori Dosen/Peneliti</span>
                    <span class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">{{ $researchers->count() }}</span>
                </button>
            </div>

            {{-- Tab: Publikasi --}}
            <div x-show="tab === 'publikasi'" x-cloak @if($tab === 'publikasi') style="display:block" @endif>
                @if($publications->count() > 0)
                    <div class="grid grid-cols-1 gap-gutter-lg">
                        @foreach ($publications as $publication)
                            <x-publication-card :publication="$publication" />
                        @endforeach
                    </div>
                    <div class="pt-gutter-xl">
                        {{ $publications->links() }}
                    </div>
                @else
                    <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-xl text-center">
                        <span class="material-symbols-outlined text-[40px] text-light-outline mb-gutter-sm block" aria-hidden="true">search_off</span>
                        <p class="font-headline text-title-md text-light-primary mb-1">Publikasi tidak ditemukan</p>
                        <p class="font-body text-body-md text-light-on-surface-variant mb-gutter-md">Coba ubah kata kunci atau longgarkan filter pencarian Anda.</p>
                        <a href="{{ route('research.index', ['tab' => 'publikasi']) }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">Reset pencarian</a>
                    </div>
                @endif
            </div>

            {{-- Tab: Direktori Peneliti --}}
            <div x-show="tab === 'peneliti'" x-cloak @if($tab === 'peneliti') style="display:block" @endif>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                    @foreach ($researchers as $researcher)
                        <article class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md hover:border-accent transition-colors duration-state-change">
                            <div class="flex items-center gap-gutter-md">
                                <div class="w-16 h-16 rounded-full overflow-hidden bg-light-surface-container border border-light-outline-variant shrink-0">
                                    @if(!empty($researcher->photo))
                                        <img src="{{ $researcher->photo }}" alt="{{ $researcher->name }}" class="w-full h-full object-cover" loading="lazy">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-light-primary font-headline text-title-md">
                                            {{ collect(explode(' ', $researcher->name))->filter()->take(2)->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-headline text-title-md text-light-on-surface leading-snug">{{ $researcher->name }}</h3>
                                    <p class="font-mono text-mono-sm text-light-outline mt-1">NIDN {{ $researcher->nidn }}</p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach (collect(explode('&', str_replace([',',';','/'], '&', $researcher->expertise)))->map(fn($s)=>trim($s))->filter()->take(3) as $tag)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">{{ $tag }}</span>
                                    @endforeach
                                </div>
                                @if(!empty($researcher->bio))
                                    <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-3">{{ $researcher->bio }}</p>
                                @endif
                            </div>
                            <div class="mt-auto pt-gutter-sm border-t border-light-surface-container flex items-center justify-between gap-gutter-sm">
                                <span class="font-body text-body-sm text-light-on-surface-variant">
                                    <span class="font-label text-label-md text-light-primary">{{ $researcher->publications_count }}</span> publikasi
                                </span>
                                <a href="{{ route('research.index', ['q' => $researcher->name, 'tab' => 'publikasi']) }}" class="font-label text-label-md text-light-secondary hover:text-light-primary transition-colors duration-state-change">Lihat riset</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

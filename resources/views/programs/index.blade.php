@extends('layouts.app')

@section('title', 'Program Studi')

@section('content')
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-10 flex flex-col gap-gutter-md">
            <span class="font-label text-label-md text-light-secondary">Pendidikan Unggulan</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Program Studi</h1>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                Program studi di ITAS 3 dirancang untuk membekali mahasiswa dengan dasar sains yang kuat, kemampuan rekayasa, dan budaya riset yang kolaboratif.
            </p>
        </div>
    </section>

    <section class="bg-light-surface-container-low">
        <div class="container-page py-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    @php
                        $accreditationGood = str_contains(strtolower($program->accreditation ?? ''), 'unggul') || ($program->accreditation ?? '') === 'A';
                    @endphp
                    <article class="p-gutter-lg rounded-md border border-light-outline-variant bg-light-surface flex flex-col justify-between gap-gutter-md hover:border-accent transition-colors duration-state-change">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex w-fit px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $program->degree }}</span>
                                <span class="inline-flex items-center px-3 py-0.5 rounded-full {{ $accreditationGood ? 'bg-success-tint text-success' : 'bg-accent-tint text-light-secondary' }} font-label text-label-md">
                                    Akreditasi {{ $program->accreditation }}
                                </span>
                            </div>
                            <h2 class="font-headline text-headline-md text-light-on-surface">{{ $program->name }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program->description }}</p>
                        </div>
                        <div class="pt-gutter-sm border-t border-light-surface-container flex items-center gap-gutter-sm text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">school</span>
                            <span class="font-body text-body-sm">Jenjang {{ $program->degree }} • Institut Teknologi Alam Semesta 3</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

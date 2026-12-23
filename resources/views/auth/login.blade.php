@extends('layouts.app')

@section('title', 'Masuk Admin')

@section('content')
<section class="min-h-[calc(100vh-10rem)] bg-light-surface-container-low flex items-center justify-center px-gutter-md py-12">
    <div class="w-full max-w-md bg-light-surface border border-light-outline-variant rounded-lg p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
        <div class="flex flex-col items-center text-center gap-gutter-sm">
            <div class="w-12 h-12 rounded bg-light-primary text-light-on-primary flex items-center justify-center">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.75"/>
                    <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(-24 12 12)" stroke="#38BDF8" stroke-width="1.75"/>
                    <circle cx="12" cy="12" r="2" fill="currentColor"/>
                </svg>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-md text-light-primary">Portal Admin ITAS 3</h1>
                <p class="font-body text-body-sm text-light-on-surface-variant">Masuk untuk mengelola publikasi riset, berita, dan data akademik.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container px-gutter-md py-3 text-light-on-error-container">
                <p class="font-label text-label-md">{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md">
            @csrf

            <label class="flex flex-col gap-gutter-xs w-full">
                <span class="font-label text-label-md text-light-on-surface">Email Institusi</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 pointer-events-none">mail</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@itn.ac.id"
                        class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none">
                </div>
            </label>

            <label class="flex flex-col gap-gutter-xs w-full">
                <span class="font-label text-label-md text-light-on-surface">Kata Sandi</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-light-outline absolute left-3 pointer-events-none">lock</span>
                    <input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"
                        class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none">
                </div>
            </label>

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-accent" @checked(old('remember'))>
                <span class="font-body text-body-sm text-light-on-surface-variant">Ingat saya</span>
            </label>

            <button type="submit"
                class="mt-1 w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                <span>Masuk</span>
            </button>
        </form>

        <div class="pt-gutter-md border-t border-light-surface-container text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-secondary hover:text-light-primary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda Portal</span>
            </a>
        </div>
    </div>
</section>
@endsection

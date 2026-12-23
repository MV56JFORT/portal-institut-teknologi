@extends('layouts.admin')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Pengguna')
@section('content')
<div class="max-w-3xl flex flex-col gap-gutter-lg">
    <div>
        <h1 class="font-headline text-headline-md text-light-primary">Tambah Pengguna</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Buat akun admin atau editor baru.</p>
    </div>
    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
        @csrf
        @include('admin.users._form', ['user' => null])
        <div class="flex items-center gap-gutter-sm pt-gutter-sm border-t border-light-surface-container">
            <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">Batal</a>
        </div>
    </form>
</div>
@endsection

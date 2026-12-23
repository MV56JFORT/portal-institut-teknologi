@extends('layouts.admin')
@section('title', 'Edit Peneliti')
@section('page-title', 'Peneliti')
@section('content')
<div class="max-w-3xl flex flex-col gap-gutter-lg">
    <div><h1 class="font-headline text-headline-md text-light-primary">Edit Peneliti</h1><p class="font-body text-body-md text-light-on-surface-variant">Perbarui data dosen/peneliti.</p></div>
    <form method="POST" action="{{ route('admin.researchers.update', $researcher) }}" enctype="multipart/form-data" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
        @csrf @method('PUT')
        @include('admin.researchers._form', ['researcher' => $researcher])
        <div class="flex items-center gap-gutter-sm pt-gutter-sm border-t border-light-surface-container">
            <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary">Simpan Perubahan</button>
            <a href="{{ route('admin.researchers.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">Batal</a>
        </div>
    </form>
</div>
@endsection
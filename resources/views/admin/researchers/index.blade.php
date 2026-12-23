@extends('layouts.admin')
@section('title', 'Kelola Peneliti')
@section('page-title', 'Peneliti')
@section('content')
<div class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-md text-light-primary">Direktori Peneliti</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola data dosen/peneliti.</p>
        </div>
        <a href="{{ route('admin.researchers.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span><span>Tambah Peneliti</span></a>
    </div>
    <div class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">NIDN</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Keahlian</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Publikasi</th>
                        <th class="px-gutter-lg py-3 text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-surface-container">
                    @forelse ($researchers as $researcher)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center gap-gutter-sm">
                                    @if($researcher->photo)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($researcher->photo) }}" alt="{{ $researcher->name }}" class="w-9 h-9 object-cover rounded-full border border-light-outline-variant">
                                    @endif
                                    <div>
                                        <div class="font-body text-body-md text-light-on-surface">{{ $researcher->name }}</div>
                                        <div class="font-body text-body-sm text-light-on-surface-variant">{{ $researcher->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm text-light-on-surface-variant">{{ $researcher->nidn }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($researcher->expertise, 50) }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ $researcher->publications_count }}</td>
                            <td class="px-gutter-lg py-gutter-md text-right">
                                <div class="inline-flex items-center gap-gutter-xs">
                                    <a href="{{ route('admin.researchers.edit', $researcher) }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container" aria-label="Edit"><span class="material-symbols-outlined text-[18px]">edit</span></a>
                                    <form method="POST" action="{{ route('admin.researchers.destroy', $researcher) }}" onsubmit="return confirm('Hapus peneliti ini? (Publikasi terkait juga akan terhapus)')">@csrf @method('DELETE')<button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-error hover:bg-light-error-container" aria-label="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-gutter-lg py-10 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data peneliti.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant">{{ $researchers->links() }}</div>
    </div>
</div>
@endsection
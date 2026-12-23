@extends('layouts.admin')
@section('title', 'Kelola Fasilitas')
@section('page-title', 'Fasilitas')
@section('content')
<div class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-md text-light-primary">Fasilitas Kampus</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola data fasilitas kampus.</p>
        </div>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span><span>Tambah Fasilitas</span></a>
    </div>
    <div class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Fasilitas</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Deskripsi</th>
                        <th class="px-gutter-lg py-3 text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-surface-container">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex items-center gap-gutter-sm">
                                    @if($facility->image)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($facility->image) }}" alt="{{ $facility->name }}" class="w-14 h-10 object-cover rounded border border-light-outline-variant">
                                    @endif
                                    <span class="font-body text-body-md text-light-on-surface">{{ $facility->name }}</span>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 90) }}</td>
                            <td class="px-gutter-lg py-gutter-md text-right">
                                <div class="inline-flex items-center gap-gutter-xs">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container" aria-label="Edit"><span class="material-symbols-outlined text-[18px]">edit</span></a>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">@csrf @method('DELETE')<button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-error hover:bg-light-error-container" aria-label="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-gutter-lg py-10 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data fasilitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant">{{ $facilities->links() }}</div>
    </div>
</div>
@endsection

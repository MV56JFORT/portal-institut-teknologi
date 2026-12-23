@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman')
@section('page-title', 'Berita & Pengumuman')

@section('content')
<div class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-md text-light-primary">Berita &amp; Pengumuman</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola konten berita dan pengumuman kampus.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Post</span>
        </a>
    </div>

    <div class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Kategori</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Penulis</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Tanggal</th>
                        <th class="px-gutter-lg py-3 text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-surface-container">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="font-body text-body-md text-light-on-surface">{{ $post->title }}</div>
                                <div class="font-mono text-mono-sm text-light-outline">/{{ $post->slug }}</div>
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full {{ $post->category === 'pengumuman' ? 'bg-warning-tint text-warning' : 'bg-light-primary-container text-light-on-primary-container' }} font-label text-label-sm">{{ ucfirst($post->category) }}</span>
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ $post->user->name ?? '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ $post->published_at?->format('d M Y') ?? '-' }}</td>
                            <td class="px-gutter-lg py-gutter-md text-right">
                                <div class="inline-flex items-center gap-gutter-xs">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container" aria-label="Edit">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus post ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-error hover:bg-light-error-container" aria-label="Hapus">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-10 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data post.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection

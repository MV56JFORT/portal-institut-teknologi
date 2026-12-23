@extends('layouts.admin')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Pengguna')
@section('content')
<div class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-md text-light-primary">Manajemen Pengguna</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola akun admin dan editor.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">person_add</span><span>Tambah Pengguna</span></a>
    </div>

    <div class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Email</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Role</th>
                        <th class="px-gutter-lg py-3 text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-surface-container">
                    @forelse ($users as $user)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface">
                                {{ $user->name }}
                                @if(auth()->id() === $user->id)
                                    <span class="ml-1 inline-flex px-2 py-0.5 rounded-full bg-light-surface-container font-label text-label-sm text-light-on-surface-variant">Anda</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-gutter-lg py-gutter-md">
                                <span class="inline-flex px-2 py-0.5 rounded-full font-label text-label-sm {{ $user->role === 'admin' ? 'bg-light-primary-container text-light-primary' : 'bg-light-surface-container-high text-light-on-surface-variant' }}">{{ ucfirst($user->role) }}</span>
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-right">
                                <div class="inline-flex items-center gap-gutter-xs">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container" aria-label="Edit"><span class="material-symbols-outlined text-[18px]">edit</span></a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded border border-light-outline-variant text-light-error hover:bg-light-error-container" aria-label="Hapus"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-gutter-lg py-10 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-gutter-md border-t border-light-outline-variant">{{ $users->links() }}</div>
    </div>
</div>
@endsection

@php($u = $user ?? null)
@php($isEdit = $u !== null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Nama <span class="text-light-error">*</span></span>
        <input type="text" name="name" value="{{ old('name', $u?->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Nama lengkap">
        @error('name')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Email <span class="text-light-error">*</span></span>
        <input type="email" name="email" value="{{ old('email', $u?->email) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="nama@itn.ac.id">
        @error('email')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Role <span class="text-light-error">*</span></span>
        <select name="role" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none">
            <option value="admin" @selected(old('role', $u?->role) === 'admin')>Admin</option>
            <option value="editor" @selected(old('role', $u?->role ?? 'editor') === 'editor')>Editor</option>
        </select>
        @error('role')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
        <span class="font-body text-body-sm text-light-on-surface-variant">Editor hanya dapat mengelola konten (posts/riset) dan tidak dapat mengakses manajemen pengguna, prodi, atau fasilitas.</span>
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Password @if(!$isEdit)<span class="text-light-error">*</span>@else<span class="font-body text-body-sm text-light-on-surface-variant">(kosongkan jika tidak diubah)</span>@endif</span>
        <input type="password" name="password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Minimal 8 karakter">
        @error('password')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Konfirmasi Password @if(!$isEdit)<span class="text-light-error">*</span>@endif</span>
        <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} autocomplete="new-password" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Ulangi password">
    </label>
</div>

@php($p = $program ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Nama Program Studi <span class="text-light-error">*</span></span>
        <input type="text" name="name" value="{{ old('name', $p?->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Contoh: S1 Teknik Informatika">
        @error('name')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Jenjang <span class="text-light-error">*</span></span>
        <input type="text" name="degree" value="{{ old('degree', $p?->degree) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="S1 / S2 / D4">
        @error('degree')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Akreditasi</span>
        <input type="text" name="accreditation" value="{{ old('accreditation', $p?->accreditation) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Unggul / A / Baik Sekali">
        @error('accreditation')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Deskripsi <span class="text-light-error">*</span></span>
        <textarea name="description" rows="5" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Deskripsi program studi">{{ old('description', $p?->description) }}</textarea>
        @error('description')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
</div>

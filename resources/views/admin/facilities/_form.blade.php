@php($f = $facility ?? null)
<div class="grid grid-cols-1 gap-gutter-md">
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Nama Fasilitas <span class="text-light-error">*</span></span>
        <input type="text" name="name" value="{{ old('name', $f?->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Nama fasilitas">
        @error('name')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Deskripsi <span class="text-light-error">*</span></span>
        <textarea name="description" rows="5" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Deskripsi fasilitas">{{ old('description', $f?->description) }}</textarea>
        @error('description')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <div class="flex flex-col gap-1.5">
        <label class="font-label text-label-md text-light-on-surface" for="image">Gambar (JPG/PNG/WebP, maks 2MB)</label>
        @if($f?->image)
            <div class="flex items-center gap-gutter-md mb-2">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($f->image) }}" alt="Gambar saat ini" class="w-28 h-20 object-cover rounded border border-light-outline-variant">
                <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-accent">
                    <span>Hapus gambar</span>
                </label>
            </div>
        @endif
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-sm file:mr-3 file:rounded file:border-0 file:bg-light-primary-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
        @error('image')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </div>
</div>

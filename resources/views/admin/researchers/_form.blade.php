@php($r = $researcher ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Nama <span class="text-light-error">*</span></span>
        <input type="text" name="name" value="{{ old('name', $r?->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Nama lengkap beserta gelar">
        @error('name')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">NIDN <span class="text-light-error">*</span></span>
        <input type="text" name="nidn" value="{{ old('nidn', $r?->nidn) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Nomor NIDN">
        @error('nidn')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Email</span>
        <input type="email" name="email" value="{{ old('email', $r?->email) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="nama@itn.ac.id">
        @error('email')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Bidang Keahlian <span class="text-light-error">*</span></span>
        <input type="text" name="expertise" value="{{ old('expertise', $r?->expertise) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Contoh: Kecerdasan Buatan, IoT">
        @error('expertise')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Bio</span>
        <textarea name="bio" rows="4" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Biografi singkat (opsional)">{{ old('bio', $r?->bio) }}</textarea>
        @error('bio')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label class="font-label text-label-md text-light-on-surface" for="photo">Foto (JPG/PNG/WebP, maks 2MB)</label>
        @if($r?->photo)
            <div class="flex items-center gap-gutter-md mb-2">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($r->photo) }}" alt="Foto saat ini" class="w-20 h-20 object-cover rounded-full border border-light-outline-variant">
                <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remove_photo" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-accent">
                    <span>Hapus foto</span>
                </label>
            </div>
        @endif
        <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/*" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-sm file:mr-3 file:rounded file:border-0 file:bg-light-primary-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
        @error('photo')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </div>
</div>
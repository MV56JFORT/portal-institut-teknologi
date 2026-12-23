@php($p = $post ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Judul <span class="text-light-error">*</span></span>
        <input type="text" name="title" value="{{ old('title', $p?->title) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Judul berita/pengumuman">
        @error('title')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Kategori <span class="text-light-error">*</span></span>
        <select name="category" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none">
            <option value="">Pilih kategori</option>
            <option value="berita" @selected(old('category', $p?->category) === 'berita')>Berita</option>
            <option value="pengumuman" @selected(old('category', $p?->category) === 'pengumuman')>Pengumuman</option>
        </select>
        @error('category')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Tanggal Publikasi</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $p?->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none">
        @error('published_at')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Ringkasan (excerpt)</span>
        <textarea name="excerpt" rows="2" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Ringkasan singkat (opsional)">{{ old('excerpt', $p?->excerpt) }}</textarea>
        @error('excerpt')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Konten <span class="text-light-error">*</span></span>
        <textarea name="content" rows="10" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Tulis isi berita/pengumuman">{{ old('content', $p?->content) }}</textarea>
        @error('content')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <div class="flex flex-col gap-1.5 md:col-span-2">
        <label class="font-label text-label-md text-light-on-surface" for="thumbnail">Thumbnail (JPG/PNG/WebP, maks 2MB)</label>
        @if($p?->thumbnail)
            <div class="flex items-center gap-gutter-md mb-2">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($p->thumbnail) }}" alt="Thumbnail saat ini" class="w-28 h-20 object-cover rounded border border-light-outline-variant">
                <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-accent">
                    <span>Hapus thumbnail</span>
                </label>
            </div>
        @endif
        <input id="thumbnail" type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,image/*" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-sm file:mr-3 file:rounded file:border-0 file:bg-light-primary-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
        @error('thumbnail')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </div>
</div>


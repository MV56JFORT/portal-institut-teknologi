@php($pub = $publication ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Judul Publikasi <span class="text-light-error">*</span></span>
        <input type="text" name="title" value="{{ old('title', $pub?->title) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Judul publikasi">
        @error('title')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Peneliti / Penulis <span class="text-light-error">*</span></span>
        <select name="researcher_id" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none">
            <option value="">Pilih peneliti</option>
            @foreach($researchers as $researcher)
                <option value="{{ $researcher->id }}" @selected((string) old('researcher_id', $pub?->researcher_id) === (string) $researcher->id)>{{ $researcher->name }}</option>
            @endforeach
        </select>
        @error('researcher_id')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Jenis <span class="text-light-error">*</span></span>
        <select name="type" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none">
            <option value="">Pilih jenis</option>
            @foreach(['jurnal' => 'Jurnal', 'prosiding' => 'Prosiding', 'buku' => 'Buku', 'hki' => 'HKI'] as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $pub?->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Nama Jurnal / Penerbit</span>
        <input type="text" name="journal_name" value="{{ old('journal_name', $pub?->journal_name) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Nama jurnal / konferensi / penerbit">
        @error('journal_name')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Tahun <span class="text-light-error">*</span></span>
        <input type="number" name="year" value="{{ old('year', $pub?->year ?? date('Y')) }}" required min="1900" max="2100" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="2026">
        @error('year')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">DOI / URL</span>
        <input type="url" name="doi_url" value="{{ old('doi_url', $pub?->doi_url) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="https://doi.org/...">
        @error('doi_url')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>

    <label class="flex flex-col gap-1.5 md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Abstrak <span class="text-light-error">*</span></span>
        <textarea name="abstract" rows="7" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent-tint focus:outline-none" placeholder="Abstrak publikasi">{{ old('abstract', $pub?->abstract) }}</textarea>
        @error('abstract')<span class="font-body text-body-sm text-light-error">{{ $message }}</span>@enderror
    </label>
</div>
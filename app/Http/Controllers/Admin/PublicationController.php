<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(): View
    {
        $publications = Publication::query()->with('researcher')->latest('year')->latest('id')->paginate(10);
        return view('admin.publications.index', compact('publications'));
    }

    public function create(): View
    {
        $researchers = Researcher::query()->orderBy('name')->get();
        return view('admin.publications.create', compact('researchers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePublication($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        Publication::create($validated);
        return redirect()->route('admin.publications.index')->with('success', 'Publikasi berhasil ditambahkan.');
    }

    public function edit(Publication $publication): View
    {
        $researchers = Researcher::query()->orderBy('name')->get();
        return view('admin.publications.edit', compact('publication', 'researchers'));
    }

    public function update(Request $request, Publication $publication): RedirectResponse
    {
        $validated = $this->validatePublication($request);
        $validated['slug'] = $this->uniqueSlug($validated['title'], $publication->id);
        $publication->update($validated);
        return redirect()->route('admin.publications.index')->with('success', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $publication->delete();
        return redirect()->route('admin.publications.index')->with('success', 'Publikasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePublication(Request $request): array
    {
        return $request->validate([
            'researcher_id' => ['required', 'integer', 'exists:researchers,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['jurnal', 'prosiding', 'buku', 'hki'])],
            'journal_name' => ['nullable', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'doi_url' => ['nullable', 'url', 'max:255'],
            'abstract' => ['required', 'string'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base !== '' ? $base : 'publikasi';
        $counter = 2;
        while (Publication::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }
        return $slug;
    }
}
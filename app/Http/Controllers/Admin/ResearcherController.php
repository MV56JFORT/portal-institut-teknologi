<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Researcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResearcherController extends Controller
{
    public function index(): View
    {
        $researchers = Researcher::query()->withCount('publications')->latest('id')->paginate(10);
        return view('admin.researchers.index', compact('researchers'));
    }

    public function create(): View
    {
        return view('admin.researchers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateResearcher($request);
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('researchers', 'public');
        }
        Researcher::create($validated);
        return redirect()->route('admin.researchers.index')->with('success', 'Peneliti berhasil ditambahkan.');
    }

    public function edit(Researcher $researcher): View
    {
        return view('admin.researchers.edit', compact('researcher'));
    }

    public function update(Request $request, Researcher $researcher): RedirectResponse
    {
        $validated = $this->validateResearcher($request, $researcher);
        if ($request->boolean('remove_photo') && $researcher->photo) {
            Storage::disk('public')->delete($researcher->photo);
            $validated['photo'] = null;
        }
        if ($request->hasFile('photo')) {
            if ($researcher->photo) {
                Storage::disk('public')->delete($researcher->photo);
            }
            $validated['photo'] = $request->file('photo')->store('researchers', 'public');
        }
        $researcher->update($validated);
        return redirect()->route('admin.researchers.index')->with('success', 'Data peneliti berhasil diperbarui.');
    }

    public function destroy(Researcher $researcher): RedirectResponse
    {
        if ($researcher->photo) {
            Storage::disk('public')->delete($researcher->photo);
        }
        $researcher->delete();
        return redirect()->route('admin.researchers.index')->with('success', 'Peneliti berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateResearcher(Request $request, ?Researcher $researcher = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nidn' => ['required', 'string', 'max:50', 'unique:researchers,nidn,' . ($researcher?->id ?? 'NULL') . ',id'],
            'expertise' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bio' => ['nullable', 'string'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);
        unset($validated['remove_photo']);
        return $validated;
    }
}
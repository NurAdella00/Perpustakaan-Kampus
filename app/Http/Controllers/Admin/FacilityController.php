<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $query = Facility::query();

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where('name', 'like', $like)
                ->orWhere('description', 'like', $like);
        }

        $facilities = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = MediaStorage::store($request->file('image'), 'facilities');
        }

        Facility::query()->create([
            'name' => $validated['name'],
            'slug' => Facility::generateUniqueSlug($validated['name']),
            'description' => $validated['description'],
            'operating_hours' => $validated['operating_hours'] ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $facility->image;
        if ($request->hasFile('image')) {
            MediaStorage::delete($facility->image);
            $imagePath = MediaStorage::store($request->file('image'), 'facilities');
        }

        $slug = $facility->name !== $validated['name']
            ? Facility::generateUniqueSlug($validated['name'], $facility->id)
            : $facility->slug;

        $facility->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'operating_hours' => $validated['operating_hours'] ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorage::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }
}

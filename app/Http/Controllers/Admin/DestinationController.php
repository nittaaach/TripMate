<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDestinationRequest;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        $destinations = Destination::query()
            ->with(['images', 'primaryImage'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('search') . '%')
                  ->orWhere('city', 'like', '%' . $request->input('search') . '%');
            })
            ->latest()
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create(): View
    {
        return view('admin.destinations.create');
    }

    public function store(StoreDestinationRequest $request): RedirectResponse
    {
        $validated = Arr::except($request->validated(), ['image', 'images', 'remove_image', 'remove_image_ids']);
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }
        $validated['is_active'] = $request->boolean('is_active', true);

        $destination = Destination::create($validated);

        $this->storeUploadedImages($request, $destination);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil ditambahkan.');
    }

    public function edit(Destination $destination): View
    {
        $destination->load('images');

        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(StoreDestinationRequest $request, Destination $destination): RedirectResponse
    {
        $validated = Arr::except($request->validated(), ['image', 'images', 'remove_image', 'remove_image_ids']);
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }
        $validated['is_active'] = $request->boolean('is_active', true);

        // Remove selected individual images from gallery
        $removeIds = $request->input('remove_image_ids', []);
        if (!empty($removeIds)) {
            $imagesToDelete = $destination->images()->whereIn('id', $removeIds)->get();
            foreach ($imagesToDelete as $img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }
        }

        // Legacy single remove_image toggle
        if ($request->boolean('remove_image') && $destination->image_path) {
            Storage::disk('public')->delete($destination->image_path);
            $destination->images()->where('image_path', $destination->image_path)->delete();
            $validated['image_path'] = null;
        }

        $destination->update($validated);

        $this->storeUploadedImages($request, $destination);

        // Sync primary image & destination.image_path
        $this->syncPrimaryImage($destination);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil diperbarui.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $destination->load('images');

        foreach ($destination->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        if ($destination->image_path) {
            Storage::disk('public')->delete($destination->image_path);
        }

        $destination->delete();

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil dihapus.');
    }

    protected function storeUploadedImages(Request $request, Destination $destination): void
    {
        $files = [];

        if ($request->hasFile('image')) {
            $files[] = $request->file('image');
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $files[] = $file;
            }
        }

        if (empty($files)) {
            return;
        }

        $sortOrder = (int) $destination->images()->max('sort_order') + 1;
        $hasPrimary = $destination->images()->where('is_primary', true)->exists();

        foreach ($files as $file) {
            $path = $file->store('destinations', 'public');
            $isPrimary = !$hasPrimary;
            $hasPrimary = true;

            $destination->images()->create([
                'image_path' => $path,
                'is_primary' => $isPrimary,
                'sort_order' => $sortOrder++,
            ]);
        }

        $this->syncPrimaryImage($destination);
    }

    protected function syncPrimaryImage(Destination $destination): void
    {
        $firstImage = $destination->images()->orderByDesc('is_primary')->orderBy('sort_order')->first();

        if ($firstImage) {
            if (!$firstImage->is_primary) {
                $firstImage->update(['is_primary' => true]);
            }
            $destination->update(['image_path' => $firstImage->image_path]);
        } else {
            $destination->update(['image_path' => null]);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::withCount('images')->orderBy('order')->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'event_date' => 'nullable|date',
            'author' => 'nullable|string|max:255',
            'category' => 'required|in:official_event,partner_event,education,other',
            'images' => 'required_without:image|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
            'image' => 'required_without:images|image|mimes:jpeg,png,jpg,gif|max:5120',
            'alt_text' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        $files = $request->file('images', []);
        if (empty($files) && $request->hasFile('image')) {
            $files = [$request->file('image')];
        }

        $storedPaths = [];
        foreach ($files as $file) {
            $storedPaths[] = $file->store('galleries', 'public');
        }

        $gallery = Gallery::create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'author' => filled($validated['author'] ?? null) ? $validated['author'] : 'Tim Redaksi HOBI',
            'category' => $validated['category'],
            'image_path' => $storedPaths[0],
            'alt_text' => $validated['alt_text'] ?? $validated['title'],
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        foreach ($storedPaths as $index => $path) {
            GalleryImage::create([
                'gallery_id' => $gallery->id,
                'image_path' => $path,
                'order' => $index,
            ]);
        }

        $totalFiles = count($storedPaths);
        $message = $totalFiles > 1
            ? "Galeri berhasil dibuat dengan {$totalFiles} foto."
            : 'Foto berhasil diupload.';

        return redirect()->route('galleries.index')
            ->with('success', $message);
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('images');
        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        $gallery->load('images');
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'event_date' => 'nullable|date',
            'author' => 'nullable|string|max:255',
            'category' => 'required|in:official_event,partner_event,education,other',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer',
            'alt_text' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        if ($gallery->title !== $validated['title']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $gallery->id);
        }
        $validated['author'] = filled($validated['author'] ?? null) ? $validated['author'] : 'Tim Redaksi HOBI';
        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        // Delete selected existing images
        $deleteIds = $request->input('delete_images', []);
        if (!empty($deleteIds)) {
            $toDelete = $gallery->images()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $img) {
                if ($img->image_path && Storage::disk('public')->exists($img->image_path)) {
                    Storage::disk('public')->delete($img->image_path);
                }
                if ($gallery->image_path === $img->image_path) {
                    $gallery->image_path = null;
                }
                $img->delete();
            }
        }

        // Upload new images (supports both images[] and legacy single image)
        $files = $request->file('images', []);
        if (empty($files) && $request->hasFile('image')) {
            $files = [$request->file('image')];
        }

        if (!empty($files)) {
            $nextOrder = ((int) $gallery->images()->max('order')) + 1;
            foreach ($files as $offset => $file) {
                $path = $file->store('galleries', 'public');
                GalleryImage::create([
                    'gallery_id' => $gallery->id,
                    'image_path' => $path,
                    'order' => $nextOrder + $offset,
                ]);
                if (!$gallery->image_path) {
                    $gallery->image_path = $path;
                }
            }
        }

        if (!$gallery->image_path) {
            $firstRemaining = $gallery->images()->first();
            $gallery->image_path = $firstRemaining?->image_path ?? '';
        }

        $validated['image_path'] = $gallery->image_path;
        unset($validated['images'], $validated['image'], $validated['delete_images']);

        $gallery->update($validated);

        return redirect()->route('galleries.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();

        return redirect()->route('galleries.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'galeri';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Gallery::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
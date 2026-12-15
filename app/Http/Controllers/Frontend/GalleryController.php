<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Menampilkan semua galeri
     */
    public function index(Request $request)
    {
        $query = Gallery::active()->ordered();
        
        // Pencarian
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        $galleries = $query->paginate(12);
        
        return view('frontend.gallery.index', compact('galleries'));
    }

    /**
     * Menampilkan galeri berdasarkan kategori
     */
    public function category(Request $request, $category)
    {
        $validCategories = ['official_event', 'partner_event', 'education', 'other'];
        
        if (!in_array($category, $validCategories)) {
            abort(404);
        }

        $query = Gallery::active()
            ->byCategory($category)
            ->ordered();
        
        // Pencarian
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        $galleries = $query->paginate(12);
        
        return view('frontend.gallery.index', compact('galleries', 'category'));
    }

    /**
     * Menampilkan galeri foto saja
     */
    public function photos(Request $request)
    {
        $query = Gallery::active()
            ->byCategory('foto')
            ->ordered();
        
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        $galleries = $query->paginate(12);
        
        return view('frontend.gallery.index', compact('galleries'));
    }

    /**
     * Menampilkan galeri video saja
     */
    public function videos(Request $request)
    {
        $query = Gallery::active()
            ->byCategory('video')
            ->ordered();
        
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        $galleries = $query->paginate(12);
        
        return view('frontend.gallery.index', compact('galleries'));
    }

    /**
     * Menampilkan detail galeri
     */
    public function show($slug)
    {
        $gallery = Gallery::active()
            ->with('images')
            ->where('slug', $slug)
            ->firstOrFail();

        // Ambil galeri terkait (dalam kategori yang sama)
        $relatedGalleries = Gallery::active()
            ->where('category', $gallery->category)
            ->where('id', '!=', $gallery->id)
            ->ordered()
            ->take(4)
            ->get();

        return view('frontend.gallery.show', compact('gallery', 'relatedGalleries'));
    }

    /**
     * Pencarian galeri
     */
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $galleries = Gallery::active()
            ->search($search)
            ->ordered()
            ->paginate(12);
        
        return view('frontend.gallery.index', compact('galleries', 'search'));
    }
}
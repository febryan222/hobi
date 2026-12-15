<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use SoftDeletes;
    
    protected $table = 'galleries';
    
    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'event_date',
        'author',
        'category',
        'image_path',
        'thumbnail_path',
        'alt_text',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'event_date' => 'date'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function images()
    {
        return $this->hasMany(GalleryImage::class)->orderBy('order')->orderBy('id');
    }

    protected static function booted(): void
    {
        static::forceDeleted(function (Gallery $gallery) {
            foreach ($gallery->images as $img) {
                if ($img->image_path && Storage::disk('public')->exists($img->image_path)) {
                    Storage::disk('public')->delete($img->image_path);
                }
            }
            if ($gallery->image_path && Storage::disk('public')->exists($gallery->image_path)) {
                Storage::disk('public')->delete($gallery->image_path);
            }
        });
    }

    /**
     * Scope untuk galeri aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk urutan
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')
                     ->orderBy('created_at', 'desc');
    }

    /**
     * Scope berdasarkan kategori
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope untuk pencarian fulltext
     */
    public function scopeSearch($query, $searchTerm)
    {
        $term = trim((string) $searchTerm);
        if ($term === '') {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%")
              ->orWhere('alt_text', 'like', "%{$term}%");
        });
    }

    /**
     * Accessor untuk URL gambar utama
     */
    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            $path = str_starts_with($this->image_path, 'galleries/')
                ? $this->image_path
                : 'galleries/' . $this->image_path;
            return asset('storage/' . $path);
        }
        return asset('images/default-gallery.jpg');
    }

    /**
     * Accessor untuk URL thumbnail
     */
    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_path) {
            return asset('storage/galleries/thumbs/' . $this->thumbnail_path);
        }
        return $this->image_url;
    }

    /**
     * Accessor untuk kategori yang diformat
     */
    public function getCategoryFormattedAttribute()
    {
        $categories = [
            'foto' => 'Foto',
            'video' => 'Video',
            'kompetisi' => 'Kompetisi',
            'workshop' => 'Workshop',
        ];
        
        return $categories[$this->category] ?? ucfirst($this->category);
    }

    /**
     * Accessor untuk type (kompatibilitas dengan kode sebelumnya)
     */
    public function getTypeAttribute()
    {
        return $this->category;
    }

    /**
     * Accessor untuk cover (kompatibilitas)
     */
    public function getCoverAttribute()
    {
        return $this->thumbnail_url;
    }

    /**
     * Accessor untuk image_count (default 1 karena 1 record = 1 gambar)
     */
    public function getImageCountAttribute()
    {
        return 1; // Atau bisa dihitung dari relasi jika ada
    }

    /**
     * Boot method untuk generate slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($gallery) {
            // Generate slug dari title
            $gallery->slug = \Str::slug($gallery->title);
            
            // Auto generate alt_text jika kosong
            if (empty($gallery->alt_text)) {
                $gallery->alt_text = $gallery->title;
            }
        });

        static::updating(function ($gallery) {
            if ($gallery->isDirty('title')) {
                $gallery->slug = \Str::slug($gallery->title);
            }
        });
    }
}
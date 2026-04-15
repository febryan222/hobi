<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use SoftDeletes;
    
    protected $table = 'galleries';
    
    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'image_path',
        'thumbnail_path',
        'alt_text',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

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
        return $query->whereRaw(
            "MATCH(title, description, alt_text) AGAINST(? IN BOOLEAN MODE)",
            [$searchTerm]
        );
    }

    /**
     * Accessor untuk URL gambar utama
     */
    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            return asset('storage/galleries/' . $this->image_path);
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
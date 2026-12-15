<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = [
        'gallery_id',
        'image_path',
        'order',
    ];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    public function getImageUrlAttribute(): string
    {
        $path = str_starts_with($this->image_path, 'galleries/')
            ? $this->image_path
            : 'galleries/' . $this->image_path;

        return asset('storage/' . $path);
    }
}

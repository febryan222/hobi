<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'title',
        'type',
        'description',
        'short_description',
        'start_date',
        'end_date',
        'location',
        'organizer',
        'image',
        'is_featured',
        'is_active',
        'view_count'
    ];
    
    protected $dates = ['start_date', 'end_date', 'created_at', 'updated_at', 'deleted_at'];
    
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ];
}
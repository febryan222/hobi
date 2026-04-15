<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partnership extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'logo',
        'description',
        'website',
        'contact_person',
        'email',
        'phone',
        'start_date',
        'end_date',
        'is_active',
        'order'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope untuk partnership aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk ordering
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('created_at', 'desc');
    }

    /**
     * Scope filter berdasarkan tipe
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Get type label
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            'national' => 'Nasional',
            'international' => 'Internasional'
        ];

        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Get logo URL
     */
    public function getLogoUrlAttribute()
    {
        if (!$this->logo) {
            return asset('assets/images/default-partner-logo.png');
        }

        if (filter_var($this->logo, FILTER_VALIDATE_URL)) {
            return $this->logo;
        }
        
        return asset('storage/' . $this->logo);
    }

    /**
     * Check if partnership is currently active
     */
    public function getIsCurrentAttribute()
    {
        $now = now();
        $start = $this->start_date;
        $end = $this->end_date;

        if (!$start && !$end) {
            return true;
        }

        if ($start && !$end) {
            return $now->greaterThanOrEqualTo($start);
        }

        if (!$start && $end) {
            return $now->lessThanOrEqualTo($end);
        }

        return $now->between($start, $end);
    }
}
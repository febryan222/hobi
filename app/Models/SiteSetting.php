<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'order'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get setting value by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set setting value
     */
    public static function setValue($key, $value)
    {
        $setting = self::where('key', $key)->first();
        
        if ($setting) {
            $setting->update(['value' => $value]);
        } else {
            self::create([
                'key' => $key,
                'value' => $value,
                'type' => 'text',
                'group' => 'general',
                'label' => ucwords(str_replace('_', ' ', $key))
            ]);
        }
    }

    /**
     * Get grouped settings
     */
    public static function getGroupedSettings()
    {
        return self::orderBy('group')
                  ->orderBy('order')
                  ->orderBy('key')
                  ->get()
                  ->groupBy('group');
    }

    /**
     * Get boolean value
     */
    public function getBooleanValueAttribute()
    {
        return filter_var($this->value, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get array value (for JSON stored values)
     */
    public function getArrayValueAttribute()
    {
        if ($this->type === 'json') {
            return json_decode($this->value, true) ?? [];
        }
        return [];
    }
}
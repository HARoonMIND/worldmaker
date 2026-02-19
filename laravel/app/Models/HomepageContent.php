<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageContent extends Model
{
    protected $table = 'homepage_contents';

    protected $fillable = [
        'section_name',
        'content_key',
        'content_value',
        'content_type',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    /**
     * Scope to get content by section
     */
    public function scopeBySection($query, $section = null)
    {
        if ($section === null || $section === '') {
            return $query;
        }
        return $query->where('section_name', $section);
    }

    /**
     * Scope to get only active content
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * Scope to order by sort order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Get content value as specific type
     */
    public function getValueAttribute($value)
    {
        switch ($this->content_type) {
            case 'number':
                return (int)$value;
            case 'boolean':
                return (bool)$value;
            default:
                return $value;
        }
    }
}

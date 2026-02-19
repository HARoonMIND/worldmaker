<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageCategory extends Model
{
    protected $fillable = [
        'title',
        'description',
        'icon_class',
        'color',
        'link_url',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    /**
     * Scope to get only active categories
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
}

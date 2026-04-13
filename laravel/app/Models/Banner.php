<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'caption',
        'image_path',
        'link_url',
        'link_target',
        'priority',
        'is_enabled',
        'from_date',
        'to_date',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'from_date' => 'datetime',
        'to_date' => 'datetime',
        'priority' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_enabled', true)
            ->where(function ($q) {
                $q->whereNull('from_date')
                    ->orWhere('from_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('to_date')
                    ->orWhere('to_date', '>=', now());
            });
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('priority', 'asc')->orderBy('created_at', 'desc');
    }

    public function isActive(): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        if ($this->from_date && $this->from_date > now()) {
            return false;
        }

        if ($this->to_date && $this->to_date < now()) {
            return false;
        }

        return true;
    }
}

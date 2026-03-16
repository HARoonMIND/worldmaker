<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'contact_person',
        'description',
        'services',
        'opening_time',
        'closing_time',
        'supplier_category_id',
        'is_active',
    ];

    protected $casts = [
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(SupplierCategory::class);
    }

    public function getOpeningTimeAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value)->format('h:i A') : null;
    }

    public function getClosingTimeAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value)->format('h:i A') : null;
    }
}

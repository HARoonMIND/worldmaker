<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'company_name',
        'phone',
        'address',
        'city',
        'pincode',
        'contact_person',
        'description',
        'services',
        'opening_time',
        'closing_time',
        'logo',
        'terms_accepted',
        'supplier_category_id',
        'is_active',
    ];

    protected $casts = [
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
        'is_active' => 'boolean',
        'terms_accepted' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(SupplierCategory::class, 'supplier_category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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

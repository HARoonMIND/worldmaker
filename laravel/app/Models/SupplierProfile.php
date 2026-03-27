<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'contact_person',
        'description',
        'services',
        'opening_time',
        'closing_time',
        'supplier_category_id',
        'logo',
        'address',
        'city',
        'pincode',
        'terms_accepted',
    ];

    protected $casts = [
        'terms_accepted' => 'boolean',
    ];

    /**
     * Get the user that owns the supplier profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the supplier category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(SupplierCategory::class, 'supplier_category_id');
    }
}

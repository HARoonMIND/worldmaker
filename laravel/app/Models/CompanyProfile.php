<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_type',
        'company_name',
        'is_active',
        'age_of_company',
        'number_of_members',
        'address',
        'city',
        'pincode',
        'telephone',
        'mobile',
        'fax',
        'opening_time',
        'closing_time',
        'working_days_from',
        'working_days_to',
        'overview',
        'website',
        'logo',
        'terms_accepted',
    ];

    protected $casts = [
        'terms_accepted' => 'boolean',
    ];

    /**
     * Get the user that owns the company profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the company category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CompanyCategory::class, 'company_category_id');
    }
}

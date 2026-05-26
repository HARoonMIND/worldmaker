<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_listings';

    protected $fillable = [
        'title',
        'description',
        'location',
        'job_type',
        'job_poster_type',
        'category_id',
        'type_category_id',
        'supplier_category_id',
        'application_email',
        'application_url',
        'salary_min',
        'salary_max',
        'salary_currency',
        'salary_period',
        'company_name',
        'company_website',
        'company_tagline',
        'company_video_url',
        'company_twitter',
        'company_logo',
        'closing_date',
        'application_limit',
        'is_active',
        'is_featured',
        'supplier_id',
        'user_id',
        'published_at',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'closing_date' => 'date',
        'published_at' => 'datetime',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'application_limit' => 'integer',
    ];

    public function supplierCategory(): BelongsTo
    {
        return $this->belongsTo(SupplierCategory::class, 'supplier_category_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getFormattedSalaryAttribute(): string
    {
        if ($this->salary_min && $this->salary_max) {
            return number_format($this->salary_min) . ' - ' . number_format($this->salary_max) . ' ' . $this->salary_currency;
        } elseif ($this->salary_min) {
            return number_format($this->salary_min) . ' ' . $this->salary_currency . ' / Year';
        }
        return 'Negotiable';
    }

    public function getJobTypeLabelAttribute(): string
    {
        return match($this->job_type) {
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Contract',
            'internship' => 'Internship',
            'freelance' => 'Freelance',
            default => ucfirst(str_replace('_', ' ', $this->job_type)),
        };
    }

    public function getApplicationCountAttribute(): int
    {
        return $this->applications()->count();
    }

    public function isOpenForApplications(): bool
    {
        \Log::debug('isOpenForApplications job#' . $this->id . ' is_active=' . var_export($this->is_active, true) . ' closing_date=' . var_export($this->closing_date, true) . ' application_limit=' . $this->application_limit . ' application_count=' . $this->application_count);

        if (!$this->is_active) {
            \Log::debug('isOpenForApplications: blocked by is_active');
            return false;
        }

        if ($this->closing_date && $this->closing_date->isPast()) {
            \Log::debug('isOpenForApplications: blocked by closing_date');
            return false;
        }

        if ($this->application_limit > 0 && $this->application_count >= $this->application_limit) {
            \Log::debug('isOpenForApplications: blocked by application_limit');
            return false;
        }

        return true;
    }
}

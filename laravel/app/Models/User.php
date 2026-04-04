<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($user) {
            error_log('User Model creating - Type: ' . $user->type);
        });
        
        static::created(function ($user) {
            error_log('User Model created - ID: ' . $user->id . ', Type: ' . $user->type);
        });
        
        static::saving(function ($user) {
            error_log('User Model saving - Type: ' . $user->type);
        });
        
        static::saved(function ($user) {
            error_log('User Model saved - ID: ' . $user->id . ', Type: ' . $user->type);
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'type',
        'is_active',
        'phone',
        'photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if user is a student
     */
    public function isStudent(): bool
    {
        return $this->type === 'student';
    }

    /**
     * Check if user is a supplier
     */
    public function isSupplier(): bool
    {
        return $this->type === 'supplier';
    }

    /**
     * Check if user is a company
     */
    public function isCompany(): bool
    {
        return $this->type === 'company';
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }

    /**
     * Get the student profile associated with the user.
     */
    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    /**
     * Get the supplier profile associated with the user.
     */
    public function supplierProfile()
    {
        return $this->hasOne(SupplierProfile::class);
    }

    /**
     * Get the company profile associated with the user.
     */
    public function companyProfile()
    {
        return $this->hasOne(CompanyProfile::class);
    }
}

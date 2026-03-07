# Laravel 5.2 to Laravel 11 Upgrade Guide

## Overview

This guide will help you upgrade your Laravel application from version 5.2 to the latest version (11.x).

## Prerequisites

- PHP 8.2 or higher
- Composer 2.0 or higher
- Database backup

## Step 1: Update Dependencies

The composer.json has been updated to use Laravel 11.x and compatible dependencies.

## Step 2: Run Composer Update

```bash
composer update
```

## Step 3: Update Configuration Files

### app.php Configuration

The config/app.php needs to be updated to Laravel 11 format. Key changes:

- New timezone configuration
- Updated provider and alias loading
- New maintenance configuration
- Updated encryption settings

### auth.php Configuration

Update authentication configuration for Laravel 11:

- New guards configuration
- Updated providers structure
- Password hashing settings

## Step 4: Update Models

### Student Model

- Add Notifiable trait
- Update hidden array to include remember_token
- Update casts for new Laravel features

### Other Models

- Update all models to use new Laravel 11 conventions
- Add missing traits (HasFactory, Notifiable, etc.)

## Step 5: Update Controllers

- Update request handling
- Fix deprecated method calls
- Update validation syntax
- Fix response formatting

## Step 6: Update Routes

- Update route definitions to new syntax
- Fix middleware registration
- Update route model binding

## Step 7: Update Views

- Fix Blade syntax issues (already done)
- Update form handling
- Fix asset loading

## Step 8: Database Updates

- Run new migrations
- Update existing migrations for Laravel 11 compatibility
- Fix foreign key constraints

## Step 9: Environment Variables

Update .env file with new required variables:

```
APP_NAME=Laravel
APP_URL=http://localhost
APP_TIMEZONE=Asia/Kolkata
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
```

## Step 10: Security Updates

- Update authentication guards
- Fix session configuration
- Update CSRF protection
- Fix password hashing

## Step 11: Testing

After upgrade:

1. Clear all caches: `php artisan optimize:clear`
2. Run migrations: `php artisan migrate`
3. Test authentication
4. Test all routes
5. Test database operations

## Common Issues and Solutions

### 1. Authentication Issues

- Update User model to implement new interfaces
- Fix remember_token column issues
- Update password hashing

### 2. Blade Template Issues

- Fix null coalescing operator (already fixed)
- Update directive syntax
- Fix asset loading

### 3. Database Issues

- Update migration syntax
- Fix foreign key constraints
- Update model relationships

### 4. Configuration Issues

- Update config file structure
- Fix environment variable loading
- Update service providers

## Post-Upgrade Checklist

- [ ] Application loads without errors
- [ ] Database migrations run successfully
- [ ] Authentication works correctly
- [ ] All routes respond correctly
- [ ] Blade templates render properly
- [ ] Forms submit correctly
- [ ] File uploads work
- [ ] Email functionality works
- [ ] Caching works correctly

## Rollback Plan

If the upgrade fails:

1. Restore composer.json to original version
2. Run `composer install`
3. Restore database backup
4. Test application functionality

## Notes

- This is a major version upgrade (5.2 → 11.x)
- Some features may need complete rewriting
- Third-party packages may need updates or replacements
- Test thoroughly in development before production deployment

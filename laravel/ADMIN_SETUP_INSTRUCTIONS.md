# Admin User Setup Instructions

## Creating Admin User on Server

Since the local environment doesn't have database access to the server, you need to run the following commands on the server to create the admin user.

### Method 1: Run Specific Seeder (Recommended)

```bash
# Navigate to your Laravel project directory on server
cd /path/to/your/laravel/project

# Run only the admin user seeder
php artisan db:seed --class=AdminUserSeeder
```

### Method 2: Run All Seeders

```bash
# Navigate to your Laravel project directory on server
cd /path/to/your/laravel/project

# Run all seeders (this will create admin user plus other seeders)
php artisan db:seed
```

### Method 3: Using Tinker (Alternative)

```bash
# Navigate to your Laravel project directory on server
cd /path/to/your/laravel/project

# Open Laravel Tinker
php artisan tinker

# Run this command in tinker
$user = new \App\Models\User();
$user->name = 'admin';
$user->username = 'admin';
$user->email = 'admin@worldmakers.in';
$user->password = bcrypt('Admin@12345!');
$user->type = 'admin';
$user->is_active = true;
$user->save();
echo 'Admin user created with ID: ' . $user->id;
exit
```

### Method 4: Update Existing Admin User (Recommended)

Since there's already an admin user with ID 1, use this method:

```bash
# Navigate to your Laravel project directory on server
cd /path/to/your/laravel/project

# Run the update script for existing admin user
php update_existing_admin.php
```

This script will:
- Find the existing user with ID 1
- Update it with admin credentials
- Reset password to `Admin@12345!`
- Set user type to `admin`
- Activate the user account
- Verify password works correctly

### Method 5: Password Reset Script (Alternative)

```bash
# Navigate to your Laravel project directory on server
cd /path/to/your/laravel/project

# Run the password reset script
php reset_admin_password.php
```

This script will:
- Check if admin user exists
- Create admin user if it doesn't exist
- Reset password to ensure it's correct
- Verify password hashing works properly

## Admin Login Credentials

After running any of the above methods, you can login with:

- **Employee Code/Username**: admin
- **Password**: Admin@12345!
- **User Type**: admin

**Important**: Use "admin" as the Employee Code/Username in the login form, NOT the email address.

## Access Admin Dashboard

1. Go to your website login page
2. Login with the admin credentials
3. You will be automatically redirected to the admin dashboard at `/admin-dashboard`

## Verify Admin User

To verify the admin user was created, you can run:

```bash
php artisan tinker
\App\Models\User::where('type', 'admin')->first();
```

This will show you the admin user details if created successfully.

## Notes

- The seeder will not create duplicate admin users
- If an admin user already exists, it will skip creation
- Make sure your database connection is properly configured on the server
- The admin dashboard uses the gray AdminLTE layout as requested

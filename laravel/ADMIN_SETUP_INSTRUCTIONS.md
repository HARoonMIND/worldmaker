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

## Admin Login Credentials

After running any of the above methods, you can login with:

- **Username**: admin
- **Password**: Admin@12345!
- **Email**: admin@worldmakers.in
- **User Type**: admin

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

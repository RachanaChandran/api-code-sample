Codetentacles Technologies - Laravel API Scaffold
------------------------------------------------
This zip contains a scaffold for the requested Admin & Seller APIs using Laravel + Sanctum style.
It is a code scaffold (PHP files + migrations + Postman collection). To run it you must create a Laravel project
(Laravel 10/11/12) and copy these files into the appropriate locations.

Quick install (example):
1. Create a new Laravel project:
   composer create-project laravel/laravel api-sample
2. Copy the files from this scaffold into your project, matching paths shown.
3. Install Sanctum:
   composer require laravel/sanctum
   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   php artisan migrate
4. Add HasApiTokens trait to app/Models/User.php (see scaffold)
5. Run the server:
   php artisan serve
6. Import the Postman collection (postman_collection.json) to test APIs.

Notes:
- This scaffold uses a single users table for admins and sellers with a 'role' column.
- Passwords must be hashed (see seller creation controller).
- Ensure DB credentials are set in .env and migrations are run.

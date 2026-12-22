# BE20 - Laravel Middleware, Sessions and CSRF

## Requirements
- PHP 8.2 or newer
- Composer 2
- XAMPP/MySQL
- Laravel 12

## Installation on Windows / XAMPP

1. Extract this project to `C:\xampp\htdocs\BE20`.
2. Open PowerShell in that folder.
3. Create a MySQL database named `be20_employee_portal` in phpMyAdmin.
4. Install PHP dependencies:

   ```powershell
   composer install
   ```

5. Create the environment file if it does not already exist:

   ```powershell
   Copy-Item .env.example .env
   ```

   If `.env` already exists, do not overwrite it. Check that the database settings match the database you created.

6. Generate the application key and create demo data:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

7. Start Laravel:

   ```powershell
   php artisan serve
   ```

8. Open `http://127.0.0.1:8000`.

## Demo accounts

- Active employee: `EMP-0001`
- Inactive employee: `EMP-0002`

The login form includes an Employee/Admin role selector strictly to demonstrate the `admin` middleware. It is not a secure authentication design. In a real application, admin privileges must come from trusted server-side authentication and authorization data.

## Assignment features demonstrated

- `EnsureEmployeePortalAccess`: blocks visitors who have not logged in.
- `EnsureEmployeeIsActive`: checks the employee record on each protected portal request.
- `EnsureUserIsAdmin`: restricts the admin dashboard.
- Middleware aliases are registered in `bootstrap/app.php` (Laravel 12 style).
- Employee routes are grouped with middleware.
- Login and note submission use CSRF tokens (`@csrf`).
- Login routes are throttled to 10 attempts per minute.
- Note submission is throttled to 5 attempts per minute.
- Success and error flash messages are displayed in the shared layout.
- A temporary note is stored in the session using `flash()`.

## Testing

1. Visit `/portal` without logging in. You should be redirected to `/login`.
2. Log in with `EMP-0001` and Employee role. The portal should open.
3. Log out, then try `EMP-0002`. The inactive account should be rejected.
4. Log in with `EMP-0001` and Employee role, then manually visit `/admin/dashboard`. You should receive HTTP 403.
5. Log in with `EMP-0001` and Admin (demo only) role, then visit `/admin/dashboard`. The page should open.
6. Submit a note. A success message and the flashed note should appear.
7. To test CSRF protection, open browser developer tools, inspect the note form, remove its hidden `_token` input, and submit. Laravel should reject the request with HTTP 419 (Page Expired). Restore the page by refreshing it.

Do not add the login or note routes to Laravel's CSRF exception list. CSRF protection should remain enabled.

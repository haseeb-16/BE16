# BE16 - Laravel Eloquent ORM and Basic CRUD

## Setup (Windows / XAMPP)
1. Extract this folder to `C:\xampp\htdocs\BE16`.
2. Create a MySQL database named `be16_employee_management` in phpMyAdmin.
3. Copy `.env.example` to `.env`; set DB_DATABASE, DB_USERNAME=root and DB_PASSWORD= (blank for default XAMPP).
4. Run in the project folder:
```powershell
composer install
New-Item -ItemType Directory -Force bootstrap\cache
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
5. Visit http://127.0.0.1:8000.

## Included
Eloquent models for Employee, Department, Designation and EmployeeDocument; employee CRUD, search, soft-delete, trash, restore and permanent delete; department and designation CRUD; `$fillable`, relationships, casts, full-name accessor, reusable query scopes, pagination, eager loading, seeders and a feature test.

The document model and employee relationship are included; this assignment starter does not implement file-upload screens.

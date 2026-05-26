# Setup Guide

## Requirements

- PHP 8.2 or newer
- MySQL 8 or newer
- Composer
- Node.js 20 or newer
- PHP extensions: PDO MySQL, fileinfo, GD for thumbnails

## Backend

1. Create a MySQL database named `task_platform`.
2. Copy `backend/.env.example` to `backend/.env`.
3. Update database credentials.
4. Run `composer install`.
5. Run `php artisan migrate:fresh --seed`.
6. Run `php artisan serve`.

## Frontend

Run `npm install`, then `npm run dev`, and open `http://localhost:3000`.

## Queue Worker

Run `php artisan queue:work` in a separate terminal.

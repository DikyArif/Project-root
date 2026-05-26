# Architecture Decisions

## Backend Shape

The backend uses Laravel 12. Controllers handle HTTP concerns, Form Request classes validate payloads, Eloquent models describe relationships, services handle file storage and realtime events, and Laravel jobs handle background processing.

## Authentication

JWT bearer tokens are issued at login and verified on protected endpoints. Logout is client-side because the assessment does not require token revocation storage.

## Realtime

Server-Sent Events are used instead of WebSockets because they are simple to run with the PHP built-in server and fit one-way task update notifications well.

## File Handling

Files are stored under `backend/storage/uploads`, outside the public web root. Downloads go through an authenticated endpoint. MIME type validation uses PHP fileinfo, and image thumbnails are generated when GD is available.

## Queue Processing

Jobs use Laravel's database queue driver so the project can run without Redis. The worker is started with `php artisan queue:work`.

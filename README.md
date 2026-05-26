# Task Management Platform

Full-stack technical assessment project using Laravel for the API backend and Next.js for the frontend.

## Stack

- Backend: Laravel 12, PHP 8.2+
- Database: MySQL 8+
- Frontend: Next.js, React, TypeScript
- Realtime: Server-Sent Events
- Auth: JWT bearer tokens
- Queue: Laravel database queue

## Quick Start

1. Create the database:

```sql
CREATE DATABASE task_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Configure backend env:

```bash
cd backend
cp .env.example .env
php artisan key:generate
```

3. Run migrations and seeders:

```bash
php artisan migrate:fresh --seed
```

4. Start Laravel:

```bash
php artisan serve
```

5. Start the queue worker in another terminal:

```bash
cd backend
php artisan queue:work
```

6. Start Next.js:

```bash
cd frontend
npm run dev
```

Then visit `http://localhost:3000`.

## Demo Login

- Email: `admin@example.com`
- Password: `password`

## Project Structure

```text
backend/
  app/
  database/
  routes/
  tests/
frontend/
  src/app/
documentation/
```

## API Docs

OpenAPI documentation lives at [documentation/api-docs/openapi.yaml](documentation/api-docs/openapi.yaml).

# User Management API

API REST minimal en Laravel + SQLite.

## Setup

```bash
composer install
php artisan key:generate
touch database/database.sqlite
chmod 664 database/database.sqlite
php artisan migrate --force
php artisan db:seed
```

## Start

```bash
php artisan serve
```

API: `http://localhost:8000/api/users`

## Endpoints

- `GET /api/users` - List
- `GET /api/users/{id}` - Get one
- `POST /api/users` - Create
- `PUT /api/users/{id}` - Update
- `DELETE /api/users/{id}` - Delete

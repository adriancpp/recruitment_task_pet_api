# Petstore API – Laravel client

Laravel app that talks to [Swagger Petstore API](https://petstore.swagger.io/). CRUD for the `/pet` resource: list, add, view, edit, delete. Simple web UI with forms and basic error handling.

## Requirements

- PHP 8.2+
- Composer

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

Optional: configure `PETSTORE_BASE_URL` and `PETSTORE_API_KEY` in `.env` (defaults point to the public Petstore API and `special-key`).

## Run

```bash
php artisan serve
```

Open http://127.0.0.1:8000. You’ll be redirected to the pets list. Use “Add pet” for creating, and View / Edit / Delete on the list. On a pet’s page you can upload an image (sent to Petstore API and also stored locally so it displays reliably).
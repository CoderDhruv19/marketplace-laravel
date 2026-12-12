# AroundMarket — Laravel Marketplace

A responsive OLX-style marketplace built for the Laravel Development Internship assignment. Users can register, post products or services, upload an image, browse listings, search/filter by keyword, category and city, and manage their own posts.

## Features

- Registration, login, logout and session-based authentication
- Create, view, edit and delete product/service listings
- Required listing fields: type, name, detail, category, subcategory, country, state, city, area and price
- Optional listing image upload (JPG/PNG/WebP, max 4 MB)
- Homepage with category navigation and latest listings
- Category-wise, city-wise, and city + category-wise listing pages
- Keyword search, product/service filter and price sorting
- Seller contact by email, responsive layouts and dashboard
- SQLite by default; MySQL configuration is included

## Requirements

- PHP 8.2 or newer with extensions required by Laravel (PDO, Mbstring, OpenSSL, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo)
- Composer 2
- Node.js is **not required**; styles are provided as plain CSS.

## Run locally (Windows / macOS / Linux)

1. Extract this folder and open a terminal in the project directory.
2. Install dependencies:
   ```bash
   composer install
   ```
3. Create the environment file:
   ```bash
   cp .env.example .env
   ```
   On Windows PowerShell: `Copy-Item .env.example .env`
4. Generate the application key:
   ```bash
   php artisan key:generate
   ```
5. Create the SQLite database file if it does not exist:
   - macOS/Linux: `touch database/database.sqlite`
   - Windows PowerShell: `New-Item database/database.sqlite -ItemType File`
6. Run migrations and sample data:
   ```bash
   php artisan migrate --seed
   ```
7. Create the public upload symlink:
   ```bash
   php artisan storage:link
   ```
8. Start the development server:
   ```bash
   php artisan serve
   ```
9. Open `http://127.0.0.1:8000`.

## Demo account

- Email: `demo@aroundmarket.test`
- Password: `password123`

The seeder creates a demo seller, sample categories and three sample listings. Change/remove the demo account before a public deployment.

## MySQL instead of SQLite

Create a database (for example `around_market`) and update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=around_market
DB_USERNAME=root
DB_PASSWORD=
```

Then run `php artisan migrate --seed`.

## Routes

- `/` — homepage and latest listings
- `/listings` — searchable/filterable listings
- `/category/{slug}` — category page
- `/city/{city}` — city-wise listings
- `/city/{city}/category/{slug}` — city + category listings
- `/listing/{slug}` — listing details
- `/register`, `/login` — authentication
- `/sell` — create listing (authenticated)
- `/dashboard` — manage your listings (authenticated)

## Before submitting

- Replace demo content with your own screenshots/test data.
- Test registration, login, posting, image upload, edit/delete and all filters.
- Add your name and contact details to the submission note.
- Record a short walkthrough video and include the GitHub/Drive link if requested.

## Notes

This package contains the application source and Composer manifest. The `vendor/` directory is intentionally not included; run `composer install` on your machine to download Laravel and its dependencies. Do not upload `.env` or real credentials to a public repository.

# Laravel Shop

[![CI](https://github.com/hbcuong99/project-shop-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hbcuong99/project-shop-laravel/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

A small online shop built with Laravel 13: a storefront where guests browse
products and place orders, and an admin area to manage the catalogue and read
the orders.

![Home page](docs/screenshots/home.jpg)

## Features

**Storefront**

- Home page with a slider, category banners and a "Load more" product list
- Two-level category menu; category pages sorted by price
- Product pages with sale prices and other products from the shop
- Cart kept in the session, and checkout without an account
- Confirmation e-mail, sent during the request or through a queue

**Admin area** (`/admin`)

- Dashboard with totals
- Create, edit, hide and delete categories, products, posts and sliders
- Rich text descriptions and image upload
- Order list and order details

## Screenshots

| Category | Product |
| --- | --- |
| ![Category page](docs/screenshots/category.jpg) | ![Product page](docs/screenshots/product.jpg) |
| **Cart and checkout** | **Order details** |
| ![Cart](docs/screenshots/cart.jpg) | ![Order details](docs/screenshots/admin-order.jpg) |
| **Dashboard** | **Product form** |
| ![Admin dashboard](docs/screenshots/admin-dashboard.jpg) | ![Product form](docs/screenshots/admin-product-form.jpg) |

## Quick start

You need PHP 8.3 or later, Composer 2 and MySQL 8 (or SQLite). Node.js is not
needed.

```bash
git clone https://github.com/hbcuong99/project-shop-laravel.git
cd project-shop-laravel
composer install
cp .env.example .env
php artisan key:generate
# Create the database and set DB_* in .env, then:
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open <http://localhost:8000>. The admin area is at
<http://localhost:8000/admin>; the demo data creates the user
`admin@example.com` with the password `password`, for local use only.

The [installation guide](docs/INSTALLATION.md) covers SQLite, e-mail, queues
and production.

## Documentation

- [Installation guide](docs/INSTALLATION.md)
- [Architecture](docs/ARCHITECTURE.md)
- [HTTP endpoints](docs/API.md)
- [Changelog](CHANGELOG.md)

## Tests

```bash
composer test   # PHPUnit on in-memory SQLite
composer lint   # code style (Laravel Pint)
```

GitHub Actions runs both on every pull request, with PHP 8.3 to 8.5 and on
MySQL.

## Known limitations

- There is no online payment, stock management or order status.
- Every user can manage everything; there are no roles.
- These template elements are visible but do nothing yet: search, the price
  range filter, coupons, wishlist, newsletter, and the "Additional information"
  and "Reviews" tabs, which show sample text.
- Posts can be managed in the admin area but are not shown in the shop.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Please report security problems as
described in [SECURITY.md](SECURITY.md), not in a public issue.

## License

The application code is released under the [MIT license](LICENSE). The bundled
templates and libraries have their own terms; read the
[third-party notices](THIRD_PARTY_NOTICES.md) before using the project
commercially.

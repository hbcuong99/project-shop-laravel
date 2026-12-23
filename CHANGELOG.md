# Changelog

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and
the versions follow [Semantic Versioning](https://semver.org).

## [Unreleased]

## [1.0.0] - 2026-12-23

The first tagged release. See
[Upgrading from the Laravel 9 version](docs/INSTALLATION.md#upgrading-from-the-laravel-9-version).

### Added

- Sign-out button, dashboard totals and order deletion in the admin area
- `shop:create-admin` command and demo data for local development
- Automated tests and a GitHub Actions workflow
- Documentation, screenshots, license and third-party notices

### Changed

- **Requires PHP 8.3 or later**; Laravel 9 was upgraded to Laravel 13
- Prices show the sale price next to the original, and sorting uses the price
  the customer pays
- The order e-mail goes to the customer as a confirmation with the order lines
- Checkout requires an address and a valid e-mail and phone number
- Category and post lists show all items as a tree instead of pages of 20

### Fixed

- Orders without a note always failed
- An order that was saved could be reported as failed when the e-mail failed
- Empty carts could be ordered
- The product form listed products instead of categories
- Editing a top-level category or post moved it under another one
- "Active: No" was ignored in several admin forms
- Category banners on the home page led to a missing page
- "Load more" skipped pages
- Hidden products appeared on the home page
- The mini cart showed products that were not in the cart and ignored
  quantities
- Errors on products without a category, and on orders with a deleted product
- The product gallery did not start

### Security

- 129 known advisories in the PHP packages resolved; jQuery in the storefront
  updated from 3.2.1 to 3.7.1
- Uploads accept only images and no longer keep the client's file name
- Category and post names are escaped
- Sessions are renewed at login and login attempts are limited
- Removing a cart item needs a POST request with a CSRF token
- CKEditor 4 from a CDN replaced with the bundled Summernote editor

### Removed

- Unused Vite scaffolding and the Guzzle, Sail and Ignition packages

[Unreleased]: https://github.com/hbcuong99/project-shop-laravel/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/hbcuong99/project-shop-laravel/releases/tag/v1.0.0

# Contributing

Thank you for helping to improve this project.

## Report a problem or suggest a change

Open an [issue](https://github.com/hbcuong99/project-shop-laravel/issues/new/choose)
and use the matching form. For a larger change, please open an issue before you
write code. Report security problems as described in [SECURITY.md](SECURITY.md).

## Send a pull request

1. Fork the repository and follow the [installation guide](docs/INSTALLATION.md).
2. Create a branch from `master`, for example `fix/cart-total`.
3. Make one focused change. Add a test for a new feature or a fixed bug.
4. Run the checks:

   ```bash
   composer test
   composer lint          # vendor/bin/pint fixes the style
   ```

5. Update the documentation and the "Unreleased" part of
   [CHANGELOG.md](CHANGELOG.md) if users will notice the change.
6. Open the pull request and explain what changes and why. Add screenshots for
   visual changes.

## Conventions

- Validate input in a form request and put business logic in a service.
- Escape everything in views with `{{ }}`. Code that prints with `{!! !!}` must
  escape stored values itself.
- Do not edit third-party files in `public/template`, except `js/public.js`,
  `css/style.css` and `admin/js/main.js`, which belong to this project.
- Do not change migrations that are already on `master`; add a new one.
- Start commit messages with a type, such as `fix:`, `feat:`, `docs:` or
  `test:`.
- Never commit `.env` files, passwords or customer data.

By contributing you agree that your work is released under the
[MIT license](LICENSE).

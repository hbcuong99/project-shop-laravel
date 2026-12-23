# Security policy

Security fixes are made on the `master` branch and included in the next
release.

## Report a vulnerability

Please do not open a public issue. Use
[private vulnerability reporting](https://github.com/hbcuong99/project-shop-laravel/security/advisories/new)
and describe the problem, how to reproduce it and what an attacker could do.

## For operators

- Set `APP_DEBUG=false` and `SESSION_SECURE_COOKIE=true` in production.
- Never run the demo seeder on a public server; its password is public.
- Run `composer audit` regularly.

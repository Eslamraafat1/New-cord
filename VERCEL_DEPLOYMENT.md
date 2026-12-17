# Vercel deployment

This Laravel application uses a MySQL database and loads settings/offers while
booting. The checked-in container configuration uses FrankenPHP and Vercel's
container runtime; it does not package local secrets or database exports.

## Required Vercel environment

Set these in the Vercel project's Production and Preview environments before
expecting database-backed pages to render:

- `APP_KEY` — a stable Laravel key generated with `php artisan key:generate --show`
- `APP_URL` — the assigned Vercel deployment URL
- `DB_CONNECTION=mysql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` — a remotely
  reachable MySQL database containing the imported Cord Digital schema/content
- `SESSION_DRIVER=cookie`
- `CACHE_DRIVER=array`
- `QUEUE_CONNECTION=sync`

Do not use the local `.env` values or `127.0.0.1` for the production database.
Vercel containers are ephemeral, so uploaded files need durable external storage
before the application accepts production uploads.

Import the GitHub repository into Vercel after its first push. Vercel then builds
the `Dockerfile.vercel` image on pushes and creates a deployment URL.

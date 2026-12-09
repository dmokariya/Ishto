# Running the Ishto demo

Ishto is a 2015–2019 B2B social network for wholesalers, recovered from its
production host. This repository runs that 2016 codebase (Laravel 5.2, PHP 5.6)
with a **synthetic** demo network: every seller, company, product, review,
question and message below was generated for the demo. No production row or
image is included, and no production credential is used.

## Requirements

- Docker Desktop (or Docker Engine + the Compose plugin)
- About 2 GB of free disk for the images and volumes
- On Apple Silicon: Docker Desktop with **Rosetta / x86 emulation enabled**.
  Both `php:5.6-apache` and `mysql:5.7` are amd64-only images; Compose already
  sets `platform: linux/amd64`.

## Start it

From the repository root:

```bash
docker compose up
```

Then open **http://localhost:8080**.

The first start takes a few minutes:

1. builds the PHP 5.6 + Apache image and installs Composer dependencies;
2. waits for MySQL 5.7;
3. creates `.env` and an `APP_KEY` in your checkout (both are gitignored);
4. writes `public/config.local.php` and `public/lib/config.local.php` for the
   legacy scripts;
5. runs the migrations and seeds the demo network (once - the seeder is
   idempotent);
6. starts Apache on port 80 (published as 8080).

Watch progress with `docker compose logs -f app`. On later starts the whole
boot is a few seconds.

To stop: `docker compose down` (the database and `vendor/` live in named
volumes and survive). To stop and delete everything:
`docker compose down -v`.

## Seeded accounts

All accounts share the password **`demo1234`**.

| Login | Where | What it is |
|---|---|---|
| `seller01@example.com` | `/login` | Seller with products, company, followers and reviews |
| `seller02@example.com` … `seller40@example.com` | `/login` | The other seeded sellers |
| `buyer01@example.org` … `buyer04@example.org` | `/login` | Buyers who ask and answer questions on `/discuss` |
| `demo-admin` | `/admin/login.php` (when the legacy panel is present) | Row in the legacy `admin` table, same password |

Profile URLs are `/user/{u_name}`; the seeded names are
`firstname.lastnameNN`, for example `/user/amina.abadi01`.

The seed data is deliberately shaped so every page has something to show:

| Data | Count |
|---|---|
| Sellers / buyer accounts | 40 / 4 |
| Countries, categories, subcategories | 8, 8, 24 |
| Company profiles | 40 |
| Products (3–5 placeholder photos each) | 120 |
| Follow edges | 60 |
| Supplier reviews | 30 |
| Q&A threads / answers / comments | 12 / 30 / 12 |
| Chat messages / stored transcripts | 6 / 2 |
| Email templates | 4 |

Placeholder images are committed under `database/seed-assets/` (334 PNGs,
about 275 KB in total) and copied into `public/upload/` by the seeder.

## Reset the demo data

Keep the volumes, wipe and rebuild the tables, reseed:

```bash
docker compose exec app php artisan migrate:refresh --seed
```

Full reset, including the Composer dependencies:

```bash
docker compose down -v
docker compose up --build
```

If you only want to re-copy the placeholder images:

```bash
docker compose exec app php artisan db:seed
```

The seeder always refreshes the images in `public/upload/`, then stops before
inserting rows if the `users` table is not empty - it refuses to merge demo
accounts into a database that already has some.

## Running without Docker

You need PHP 5.6 (with `pdo_mysql`, `mbstring`, `gd`, `mcrypt`) and MySQL 5.7.
The app does not run on PHP 8.

```bash
./scripts/setup-local.sh          # .env, APP_KEY, config.local.php, directories
# edit DB_* in .env so they point at a database you can write to
php artisan migrate --seed
php artisan serve                 # http://localhost:8000
```

`./scripts/setup-local.sh --seed` does the migration and seeding for you.

Composer 2.2.x is the last version that runs on PHP 5.6; the Docker image pins
it. If you need to regenerate the placeholder images:

```bash
python3 scripts/generate-seed-images.py
```

## Things to know

- **Nothing is upgraded.** Laravel 5.2 and PHP 5.6 are end-of-life; this is a
  preservation demo, not a starting point for production work.
- **Mail is written to a log.** `MAIL_DRIVER=log`, so signup and contact mails
  end up in `storage/logs/laravel.log` instead of being sent.
- **No external services.** Social login, SMS verification, CometChat and the
  old Android push stack are configured but inert; their keys are empty.
- **The bundled third-party apps are not part of this checkout.** `public/forum`,
  `public/cometchat`, `public/blog` and similar directories are excluded from
  the public repository, so their URLs 404. The first-party Q&A board at
  `/discuss` is the working one.
- **File ownership on Linux.** The container runs Apache as `www-data`, so the
  entrypoint changes the owner of `storage/`, `bootstrap/cache/` and
  `public/upload/` in your checkout. That is what makes uploads work; use
  `sudo` if you need to edit those files directly.
- **Port 8080.** Change the `ports:` mapping in `docker-compose.yml` if it is
  taken; update `APP_URL` in the same file and re-run `docker compose up`.

## Troubleshooting

| Symptom | Fix |
|---|---|
| `port is already allocated` | Change `"8080:80"` in `docker-compose.yml` |
| Blank page, HTTP 500 | `docker compose logs app` and `storage/logs/laravel.log` |
| `No such file or directory` for uploads | Run `php artisan db:seed` inside the container to re-copy the placeholders |
| MySQL container exits on Apple Silicon | Enable Rosetta in Docker Desktop settings, then `docker compose up` |
| Login rejects `demo1234` | The database is not the seeded one; run `migrate:refresh --seed` |

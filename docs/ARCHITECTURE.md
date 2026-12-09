# Ishto architecture

A snapshot of how the live site is put together, as recovered on 2026-12-09.

## Stack

| Layer | What |
|---|---|
| Framework | Laravel **5.2** (`composer.json`, `app/Http/routes.php`) |
| PHP | **5.6.40** on the host |
| Database | MySQL/MariaDB 10.11, database `ishto`, **206 tables** |
| Web root | `public_html/` → mapped here to `public/` |
| App root | the hosting home directory (not above `public/`) |
| Host | Shared cPanel hosting in Singapore, behind Cloudflare |
| Front door | Cloudflare (proxied), SSL terminated there |

## Application routes (`app/Http/routes.php`, 168 lines)

- `/` home, `/products/{cat}/{subcat}` catalogue, `/product/{id}` product page
- `/user/{name}` profiles with tabs: products, reviews, followers, following
- `/discuss` Q&A board: categories, tags, threads, answers, comments
- `/timeline`, `/addProduct`, `/addReview`, profile + password editing
- auth: `/login`, `/signup`, `/registerUser`, `/loginUser`, `/forgotUser`,
  `/reset/password`, social login via `/fbAuth`, `/tAuth`, `/lAuth`, `/gAuth`
  (HybridAuth 2.6, Facebook/Twitter/LinkedIn/Google)
- `/terms`, `/privacy`, `/faq`, `/community`, `/contactMail`

## The parts that are not Laravel

`public/` also carries older layers that the Laravel app still links to:

| Path | What it is | Size |
|---|---|---|
| `public/admin/` | hand-written PHP admin panel (63 scripts: users, abuse reports, categories, content, broadcast messages) | 47 MB |
| `public/cometchat/` | CometChat installation (chat, video chat, chatrooms) | 238 MB |
| `public/cometchat_old/` | previous CometChat install | 82 MB |
| `public/forum/` | phpBB forum (tables `pbb_*`) | 60 MB |
| `public/blog/` | legacy WordPress blog (`wp_*` tables) | 88 MB |
| `public/MPDF53/` | mPDF 5.3 for PDF generation | 34 MB |
| `public/upload/` | user images: companies, covers, categories, countries (16,008 files) | 1.0 GB |
| `public/uploads/` | product/avatar images (2,161 files) | 189 MB |

## Data model (highlights)

| Table | Rows | Meaning |
|---|---|---|
| `users` | ~12,300 | accounts: name, email, phone, country, verification |
| `tbl_companydet` | ~4,100 | company profiles attached to users |
| `tbl_item` / `tbl_item_images` | ~940 | product showcase + photos |
| `tbl_chat_data`, `ishto_chat`, `cometchat_*` | ~200+ | messaging |
| `forum_discussion`, `discuss_answer`, `comments` | 104 threads | Q&A |
| `pbb_*`, `phpbb1_*` | — | two phpBB generations |
| `wp_*` | — | WordPress blog |
| `appdevices`, `devices`, `tbl_push_notifications` | — | old Android app devices + push (OneSignal) |
| `admin` | 1 | admin login table |

## Integrations and keys

Configured in `.env` (not in git; the original is on the host and in the
archive): Twilio SMS verification, Facebook/Twitter/LinkedIn/Google OAuth,
AWS SES SMTP for mail, OneSignal push, Cloudflare DNS, CometChat.

## Known quirks inherited from the host

- `APP_DEBUG=true` in production — stack traces are exposed to visitors.
- The hosting SSL certificate is expired/self-signed; Cloudflare hides it.
- Two CometChat installs and two phpBB table sets remain; the old ones are dead
  weight but still serve files.
- Laravel's `storage/logs` was 46 MB of old logs on the host.
- The DB still carries 2018-era records; the latest activity is ~2019, so the
  product is effectively frozen.

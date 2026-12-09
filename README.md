# Ishto

**A social network and product showcase for wholesalers, importers and exporters.**
Built in Dubai between 2015 and 2019, acquired in 2019, published here in 2026.

![The product catalogue](docs/screenshots/live-products.png)

Traders signed up, got a public profile and a company page, and uploaded photos of the goods
they dealt in. Buyers could search the catalogue, follow sellers, read three-part trust
reviews (quality, quantity, responsiveness), ask questions on a public Q&A board and message
a seller directly. It was free — the plan was to charge later for premium listings and
brokerage leads.

At its peak the site carried **924 products from about 400 sellers**, a 1,700-node category
tree and 104 discussion threads. The hosting still answers at `ishtoapp.com`; nobody has
used it since 2019.

## Run it

Needs Docker. Nothing else — no PHP, Composer or MySQL on your machine.

```bash
docker compose up
# http://localhost:8080
```

The first start builds the image, creates the database, runs the migrations and seeds a
synthetic network: 44 accounts across 6 countries, 120 products with images, follows,
reviews and a dozen Q&A threads.

| Login | Password |
|---|---|
| `seller01@example.com` … `seller40@example.com` | `demo1234` |
| `buyer01@example.org` … `buyer04@example.org` | `demo1234` |
| `demo-admin` (admin panel at `/admin`) | `demo1234` |

`docker compose down -v` resets everything. Details and troubleshooting in
[`docs/RUNNING.md`](docs/RUNNING.md).

## What is in here

- **Accounts** — email signup, Facebook/Twitter/LinkedIn/Google login, password reset, e-mail
  and SMS verification
- **Profiles and companies** — personal page, company record, cover and avatar images
- **Showcase** — add a product with up to eight photos; the app generates three thumbnail sizes
- **Discovery** — category tree filtered by country, combined product-and-people typeahead,
  infinite scroll
- **Q&A** — categories, tags, threads, answers, comments
- **Social** — follow/unfollow, a timeline built from products, reviews and follows
- **Reviews** — person-to-person ratings on quality, quantity and responsiveness
- **Admin** — a hand-written PHP panel for users, abuse reports, categories and broadcast messages

## The numbers

From the recovered production database, exported on the day the code was recovered:

| | |
|---|---|
| Accounts | 12,321 |
| …on disposable mail domains | 10,783 (87.5%) |
| …that ever listed a product | ~400 |
| Products | 924 |
| Company records | 4,118 |
| Q&A threads | 104 |
| Database tables | 206 |

The bot flood is part of the story: verification never worked properly, so between 2019 and
2021 the user table filled up with registrations from throwaway domains. The directory had
real content; the "social network" was mostly noise.

## How it was built

Laravel 5.2 on PHP 5.6, MySQL, Blade views, jQuery and Bootstrap 3. Around it sat CometChat
for messaging, a phpBB/Flarum forum, a WordPress blog, a hand-written admin panel and the API
tables for an Android app. 206 tables, 15 models, 58 views, about 2,800 lines of PHP in the
application itself.

The original code is preserved as written. Bugs that broke the product were fixed, the
security holes were closed, and nothing was upgraded — a 2016 application on a 2016 stack is
the point.

## What went wrong

1. **The network came before the catalogue.** Sellers came for buyers, not followers.
2. **Verification was cosmetic.** The OTP was returned in the HTTP response.
3. **Authorisation was missing in places.** Any visitor could change another account's
   password. That is the kind of thing you fix before launch, not after.

The full review — features, data, security and what a rebuild would look like — is in
[`docs/`](docs/): [`REVIEW-APP.md`](docs/REVIEW-APP.md),
[`SECURITY-SUMMARY.md`](docs/SECURITY-SUMMARY.md),
[`REVIEW-DATA.md`](docs/REVIEW-DATA.md), [`REBUILD-PLAN.md`](docs/REBUILD-PLAN.md).
The story of the company is in [`docs/history/`](docs/history/README.md).

## A note on safety

This is a twenty-sixteen application. PHP 5.6, Laravel 5.2 and MySQL 5.7 are all
end-of-life. The password hashing, authorisation checks, upload handling and admin panel were
repaired for this release, but **do not put this on the public internet**. It exists to be
read and run locally.

The database and user photographs in the original hosting account are not in this
repository; the demo data is generated. See [`THIRD-PARTY.md`](THIRD-PARTY.md) for the
bundled libraries and their licences.

## Licence

MIT for the application code — see [`LICENSE`](LICENSE). Third-party libraries and the
template-derived visual design keep their own licences.

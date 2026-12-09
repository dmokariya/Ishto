# Ishto — what it was, what's worth keeping, how to build it now

Synthesis of the application, data and security reviews plus a live walkthrough
of the running site on 2026-12-09. No new downloads; everything below comes from the copy in
this repo.

---

## 1. Verdict in three lines

Ishto was a **free B2B social network + product catalogue for wholesalers** — profile,
company, photo showcase, follow graph, 3-axis trust reviews, Q&A board, chat, SEO-heavy pages.
It is **not a failed idea so much as an unfinished one**: the schema is sound and the SEO
instinct was right, but three core journeys never worked, authorisation was absent, and
87.5% of the "users" were spam bots.
The rebuild is a **data-migration + greenfield app** job, not a code modernisation job.

---

## 2. What the product actually did

| Area | Reality |
|---|---|
| Accounts | Email or Facebook/Google signup, md5 passwords, verification that returned the OTP in the HTTP response |
| Profiles & companies | Person page + company record; company data was **write-only** — never rendered anywhere |
| Showcase | 924 products, up to 8 images each (`img1..img8`), 3 generated thumbnail sizes each |
| Discovery | Combined product+people typeahead, category tree filtered by seller country, infinite scroll |
| Q&A ("discuss") | Categories, tags, threads, answers, comments — **crashes in production today** |
| Social graph | Follow/unfollow (no authorisation — anyone could follow on anyone's behalf), timeline built from a UNION over products/reviews/follows |
| Reviews | Person-to-person trust rating on quality / quantity / responsiveness, not on products |
| Chat | Two dead stacks: CometChat 6.6.8 (missing shared bootstrap) and a 2017 React SPA pointing at a terminated EC2 host |
| Mobile | Android API tables populated 2013–2016 only; push queue full of undelivered "Test" rows |
| Admin | Hand-written PHP panel with SQLi login bypass and unauthenticated file endpoints |
| Marketing | AdiInviter (2015), SMS "get the app", demo video, AdSense tags, a separate WordPress blog |

The pitch, from the pitch deck: *"not another marketplace"* — a place where wholesalers get a
free online brochure plus the industry's social graph, monetised later via premium listings,
brokerage leads and exhibition ads.

---

## 3. What the data says about the business (the uncomfortable part)

- **12,321 user rows, ~87.5% junk.** 10,783 are on disposable Polish/Russian mail domains
  (`nameofname.pw` 1,168, `topserwiss.opole.pl` 1,046, …). Realistic human base: **1,000–1,500**.
- **The 2019–2021 cohort (8,756 accounts) produced zero companies and one verified account.**
  That is not a user base, it is a bot flood that was never cleaned.
- **Activity died in 2018–2019.** Notifications stop 2018-08-18 (76,636 never read), chat stops
  2019, product creation peaks 2015–2018. Post-2019 signups are spam.
- **A purge + re-registration happened between the dumps:** only 394 of 11,413 original user IDs
  survive, leaving **6,336 of 6,467 company rows orphaned**.
- **924 products survive**, all with a primary image; `tbl_item_images` is empty because images
  live in `img1..img8` columns.
- Current listings on the live site are **recent and real-looking** (Chinese acrylic-gift
  sellers), so a small trickle of use continued even after the graph went quiet.

Interpretation: the catalogue is the only durable asset. The social graph never reached
critical mass, and the spam signups destroyed any signal in it.

---

## 4. What to keep, what to bin

**Keep (migrate)**

| Asset | Why | Volume |
|---|---|---|
| Products + images | Only real content with commercial value | 924 items, ~7k images |
| Sellers who own products | The supply side, already in place | ~400–500 accounts |
| Category taxonomy | 16 top categories, 1,755 subcategories, Alibaba-shaped | `tbl_category`, `tbl_subcat` |
| Country ↔ category map | Genuinely useful cross-border filter | `tbl_category_country`, `tbl_region` |
| URL scheme | `/product/{id}/{cat}/{sub}/{slug}`, `/user/{name}` — years of (thin) SEO equity | 3 sitemap parts |
| Real Q&A threads | 104 discussions, small but on-topic | `forum_discussion` |
| Email copy | `email_templates` table, editable without deploy | ~dozen templates |

**Bin (do not port)**

- All auth, sessions, password reset, verification — rebuild, don't reuse md5 or the IDOR code.
- Admin panel (SQLi login bypass, destructive GETs, unauthenticated upload/delete).
- CometChat ×2, phpBB ×2 (actually Flarum beta), WordPress blog, AdiInviter, Android API,
  OneSignal wiring.
- 10,783 spam accounts, orphan companies, `tbl_investor` spam leads, `tbl_sitename='test11'`.
- The 71 MB of `error_log` files now sitting in the web root.

**Rotate immediately** (these leaked or are embedded in public files): DB password, SMTP/SES
keys, Twilio token, Facebook/Google OAuth secrets, Mandrill key, the `certificates` passphrase
(`ishto`), and the AdiInviter Google/Twitter/Yahoo/Hotmail/Eventbrite secrets still stored in
the DB. Delete `admin.zip`, `info.php`, `test.php` from the live host.

---

## 5. How I would build it today

The product is 90% content delivery + 10% interaction: catalogue pages, profiles, search,
Q&A, messaging. That profile decides the stack.

### Recommended

| Layer | Choice | Why |
|---|---|---|
| App | **Next.js 15 (App Router) + TypeScript** | Server-rendered catalogue pages are the SEO channel; ISR keeps 1,000+ product pages fast and cheap |
| DB | **Postgres** (Supabase or Neon) | Relational fits the domain; `pg_trgm` + generated columns for search; real constraints/FKs |
| ORM | **Drizzle** | Typed schema, SQL-first, easy one-shot migration from the old dump |
| Auth | **Supabase Auth or Auth.js** | Magic link + Google/Apple. No passwords to hash or reset |
| Images | **Cloudflare R2 + `next/image`** | 7k images → variants on demand instead of the old 3 hand-generated thumbs |
| Search | **Meilisearch / Typesense**, or Postgres FTS to start | Facets by category + country, typo tolerance — the old typeahead was the best part of the UX |
| UI | **Tailwind + shadcn/ui** | Fast, accessible, no theme archaeology |
| Email | **Resend** (or SES) | Transactional + digests |
| Chat | **Stream Chat / Ably**, or a simple DM table + Supabase Realtime | Don't self-host a chat product again |
| Deploy | **Vercel** (app) + **Cloudflare** (DNS/CDN/WAF) | Preview deploys, edge caching, bot protection |
| Analytics | **Plausible or PostHog** | The old site measured nothing you can act on |

Cost at this scale: **~$20–60/month** (Vercel hobby/pro, Supabase free→$25, R2 pennies,
Resend free tier). A rebuild is not capital-constrained; attention is.

### The alternative, and when to pick it

**Laravel 11 + Livewire or Inertia/Vue + Postgres.** Pick this if you want PHP continuity, a
cheap PHP host, or to hire from the same talent pool as before. It is the lowest-friction port
of the existing models, but you inherit the framework's conventions and a PHP-only hiring pool.
I would not choose it for a content-heavy SEO site in 2026 — Next.js does that better.

**Do not** rebuild on Laravel 5.2/PHP 5.6 "because it already works". It does not work, and both
are end-of-life.

### Data migration (the real work)

1. Load the dump into a scratch Postgres via a throwaway MySQL, or convert with a script.
2. Build a clean schema: `users`, `companies`, `products`, `product_images`, `categories`,
   `countries`, `reviews`, `follows`, `threads`, `answers`, `messages`.
3. Map: `users` → `users`; `tbl_companydet` → `companies` (drop orphans);
   `tbl_item` + `img1..img8` → `products` + `product_images`; `tbl_item.i_subcat` →
   `categories`; `tbl_follower` → `follows`; `tbl_review` → `reviews`;
   `forum_discussion`/`discuss_answer`/`comments` → `threads`/`answers`.
4. **De-duplicate people**: keep sellers with products, verified accounts, and anyone with a
   company; drop the disposable-domain cohort; keep the rest as `status = unclaimed` so nobody
   disappears silently.
5. Move images off the server to R2 in one pass, keeping the old filenames as keys.
6. **301 map every old URL** to its new counterpart; keep `/product/{id}` stable, rewrite slugs.
7. Rebuild the sitemap from clean data only — 12k spam URLs in Google's index is a liability,
   not an asset. Submit a fresh sitemap and let the old ones 404→301.

### Phases

| Phase | Scope | Done when |
|---|---|---|
| 0 (days) | Lock down the live host: remove `admin.zip`/`info.php`/`test.php`, rotate every key, turn off `APP_DEBUG` | Nothing exploitable is public |
| 1 (2–3 weeks) | New app: auth, profiles, product CRUD, image pipeline, category/country browse, search | A seller can list a product and a buyer can find it |
| 2 (1–2 weeks) | Import data + images, 301 map, sitemap, SEO metadata | Google indexes the new pages, old URLs resolve |
| 3 | Q&A, follows, reviews, DMs | The social layer, only on top of a working catalogue |
| 4 | Moderation tooling, spam defence (Turnstile, email verification that works), analytics | Signups are mostly human |

---

## 6. What you may have missed

1. **The spam flood is the product lesson, not a data-cleaning chore.** 87.5% bots means the
   signup flow had no verification that worked (the OTP was returned in the response body). Any
   rebuild needs Turnstile + real email verification on day one, or the graph is noise again.
2. **Most "features" were never reachable.** Company profiles, verification, chat, push,
   image editing all exist as code with no working UI. That is why the site feels empty.
3. **The SEO asset is thinner than it looks** — 12k URLs, most of them spam profiles. Check
   Search Console before assuming any of it is worth preserving; the product pages are the only
   ones likely to carry traffic.
4. **Live exposure is ongoing.** `admin.zip` (20 MB of admin source), `info.php`/`test.php`
   (phpinfo), `forum/error_log` (DB password in a stack trace), `public/config.php` (DB password)
   are all reachable right now. This is a "today" problem, not a rebuild problem.
5. **The company may already be wound up** — there is a "Cancellation Final Clearance" document
   in the Drive folder, and the FZE licence renewal history. Confirm the legal entity's status
   before investing in a revival; it changes whether this is a product or an archive.
6. **Domain and DNS control matter**: the site is behind Cloudflare, the origin cert is expired
   and self-signed, and the zone settings are not in this repo. Get Cloudflare account access
   recorded before anything else changes.
7. **The mobile app is not a starting point.** It was dead by 2016; if you rebuild, ship a PWA
   and skip the store.
8. **No payments were ever built.** The pitch mentioned premium listings and brokerage leads;
   the schema has an unused `bedge` premium flag. Monetisation is a design decision you still
   have to make — the codebase offers no guidance.

---

## 7. The one decision that comes before tech

Is this **preservation** or **revival**?

- Preservation: stop here. The repo and the encrypted archive are the deliverable; take the live
  site down or freeze it and rotate the leaked keys.
- Revival: the data supports a *catalogue-first* relaunch with ~400–500 real sellers and 924
  products — a niche directory that earns trust through curation, not a social network. The
  social layer (follows, Q&A, DMs) should come *after* the catalogue proves people search it.

Tech follows from that answer, not the other way round.

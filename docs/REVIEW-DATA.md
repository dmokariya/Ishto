# Ishto — live database review (data contents)

Analysed on 2026-12-09 from on-disk dumps only. No downloads, no code changes.

## 0. Sources and method

- **Current dump: `data/ishto-db-current.sql.gz`** (3,069,661 bytes, MariaDB 10.11.19 dump of
  database `ishto`, host `localhost`, exported 2026-12-09). A second, nearly identical export
  exists at `data/mysql_backup/ishto.sql.gz` (2,950,689 bytes, the host's own May 2026
  auto-backup); the newer `data/` file was used here.
- Comparison dump: `data/ishto-db-2018-09-16.sql.gz` — produced by **phpMiniAdmin 1.9**
  from an RDS instance in Mumbai, database `ishtomob_ishto`.
  Different host, different dump tool, different database name.
- Method: the current dump stores extended `INSERT` statements **one row per line** (header
  line carries the column list, following lines are `(...)` tuples). Row counts and field
  values were produced with a quote/escape-aware Python tokenizer over the decompressed
  dump, not with MySQL. Serialized blobs and long lines were never printed in full.
- Both dumps contain **exactly 206 tables, with identical table names**. No table was added
  or dropped between 2018 and 2026; only row contents changed.

---

## 1. Table inventory (206 tables, grouped by purpose)

Counts by prefix: `tbl_*` 20, other app tables 24, `adiinviter*` 6, `cometchat*` 16,
`pbb_*` 67, `phpbb1_*` 50, `wp_*` 23.

### A. Core Laravel / first-party app tables (24 non-prefixed + 20 `tbl_*`)
`users`, `migrations`, `password_resets`, `admin`, `comments`, `discuss_answer`,
`forum_categories`, `forum_discussion`, `forum_tags`, `block_user`, `contact_us`,
`countries`, `email_templates`, `ishto_chat`, `tbl_*` (below).

- **Identity / accounts:** `users` (40-column account table, see §3), `admin` (legacy
  back-office login), `password_resets` (Laravel reset table, **empty**), `migrations`
  (7 rows).
- **Social / product domain (`tbl_*`):** `tbl_item` (product catalogue), `tbl_item_images`
  (a detached image-name pool, **empty**), `tbl_imgvideo` (per-user profile photo/video
  gallery), `tbl_companydet` (company profiles), `tbl_follower` (follow graph),
  `tbl_review` (supplier reviews), `tbl_notification` (in-app notifications),
  `tbl_category` / `tbl_subcat` / `tbl_category_country` (product taxonomy),
  `tbl_interest`, `tbl_region`, `tbl_investor` (investor lead form),
  `tbl_brdcastmsg` (admin broadcast text), `tbl_push_notifications` (broadcast push copy),
  `tbl_spam` (user reports), `tbl_feedbk` / `tbl_feedbktype` (feedback + complaint types),
  `tbl_chat_data` (per-user JSON chat transcript), `tbl_sitename` (site config/logo).
- **Forum (first-party, not phpBB):** `forum_categories`, `forum_discussion`,
  `forum_tags`, `discuss_answer`, `comments`.
- **Misc:** `countries` (239 country rows incl. phone codes), `contact_us`,
  `email_templates`, `ishto_chat` (2-row simple file/message table), `block_user`.

### B. Mobile push / app-device framework (9 tables)
`appdevices`, `appdevicesubscriptions`, `devices`, `feeds`, `feeddevices`,
`messagequeue`, `certificates`, `certificatetypes`, `certificateserver`, `servers`.
This is a **third-party PHP APNs push stack** (Apple `gateway.push.apple.com` /
`gateway.sandbox.push.apple.com`), not Laravel code. See §5.

### C. CometChat (self-hosted, legacy) — 16 tables
`cometchat` (private messages), `cometchat_chatrooms`, `cometchat_chatrooms_users`,
`cometchat_chatroommessages`, `cometchat_status` (per-user online/last-seen),
`cometchat_guests`, `cometchat_session`, `cometchat_recentconversation`,
`cometchat_settings`, `cometchat_languages`, `cometchat_colors`, `cometchat_bots`,
`cometchat_block`, `cometchat_announcements`, `cometchat_users` (empty),
`cometchat_videochatsessions` (empty). This is a second, independent chat product.

### D. AdiInviter Pro (commercial invite/contacts-importer) — 6 tables
`adiinviter` (invite records + OAuth keys), `adiinviter_settings`, `adiinviter_lang`,
`adiinviter_conts`, `adiinviter_guest`, `adiinviter_queue` (empty).

### E. phpBB #1, prefix `pbb_` — 67 tables
Standard phpBB3 schema: `pbb_users`, `pbb_forums`, `pbb_topics`, `pbb_posts`,
`pbb_privmsgs*`, `pbb_acl_*`, `pbb_profile_fields*`, `pbb_search_*`,
`pbb_sessions`, `pbb_config`, etc. Mounted at **`/discuss`** (`pbb_config.script_path`),
cookie `phpbb3_jzjmn`, `server_name = ishtoapp.com`, `auth_method = db`.
This is the *only* phpBB install with data.

### F. phpBB #2, prefix `phpbb1_` — 50 tables
A **second, completely empty** phpBB3 install (0 rows in all 50 tables including
`phpbb1_config`, `phpbb1_posts`, `phpbb1_users`). Inferred: an abandoned second forum.

### G. WordPress blog — 23 tables
`wp_users`, `wp_usermeta`, `wp_posts`, `wp_postmeta`, `wp_options`, `wp_comments`
(empty), `wp_terms`/`wp_term_taxonomy`/`wp_term_relationships`/`wp_termmeta` (empty),
`wp_links` (empty). Plugins visible by table names: **Broken Link Checker**
(`wp_blc_*`), **Pretty Links** (`wp_prli_*`, all empty), **NextGEN Gallery**
(`wp_ngg_*`, all empty), Jetpack sitemaps (post types `jp_sitemap`).
`wp_options`: `siteurl = https://www.ishtoapp.com/blog`, theme `nisarg`,
13 active plugins. Sits alongside the Laravel app.

---

## 2. Row counts (exact, parsed)

94 of 206 tables contain data; **112 tables are completely empty**. Key counts:

| Table | Rows | Table | Rows |
|---|---:|---|---:|
| users | 12,321 | tbl_companydet | 6,467 |
| tbl_item | 924 | tbl_item_images | **0** |
| tbl_imgvideo | 660 | tbl_follower | 7,867 |
| tbl_review | 18 | tbl_notification | 76,636 |
| forum_discussion | 104 | discuss_answer | **0** |
| forum_categories | 9 | forum_tags | 20 |
| comments | **0** | tbl_investor | 32 |
| tbl_interest | 5 | tbl_region | 2 |
| tbl_category | 41 | tbl_subcat | 1,755 |
| tbl_category_country | 395 | countries | 239 |
| tbl_chat_data | 1,243 | ishto_chat | 2 |
| cometchat (messages) | 2,563 | cometchat_status | 14,164 |
| cometchat_guests | 8,350 | cometchat_chatrooms | 5 |
| cometchat_chatroommessages | 163 | cometchat_session | 110 |
| adiinviter | 1,505 | tbl_spam | 44 |
| block_user | 6 | tbl_feedbk | 41 |
| tbl_brdcastmsg | 1 | contact_us | 66 |
| appdevices | 1 | devices | **0** |
| appdevicesubscriptions | **0** | feeds / feeddevices | **0** |
| messagequeue | 293 | tbl_push_notifications | 97 |
| certificates | 1 | servers | 4 |
| admin | 1 | migrations | 7 |
| wp_users | 1 | wp_posts | 43 |
| wp_options | 452 | wp_usermeta | 44 |
| wp_comments | **0** | pbb_users | 2 |
| pbb_forums | 2 | pbb_topics | 1 |
| pbb_posts | 1 | phpbb1_* (all 50) | **0** |

- `AUTO_INCREMENT` values show history hidden by deletions: `users` next id 24,386 for
  12,321 live rows; `tbl_notification` next id 86,301 for 76,636 rows;
  `tbl_follower` next id 9,215 for 7,867; `tbl_item` next id 1,377 for 924.
- The only product images are the **filename columns `tbl_item.img1…img8`**;
  `tbl_item_images` exists but is empty, so it is a dead/unused design.

---

## 3. Data quality

### 3.1 Users — real vs junk
`users` = **12,321 rows**, `u_id` 503–24,385, `created_at` 2018-09-16 00:00:00 →
2026-11-24 00:30:04. `created_at` floors at exactly **2018-09-16 00:00:00**, the date the
data was migrated — i.e. all pre-2018 signup dates were overwritten by the import. (Direct
proof: the 2018 dump has 2016 `created_at` values; none survive in the current table.)

Signups by year (from `users.created_at`):

| year | 2018 | 2019 | 2020 | 2021 | 2022 | 2023 | 2024 | 2025 | 2026 |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| users | 3,363 | 6,447 | 1,432 | 877 | 37 | 99 | 25 | 18 | 23 |

**Junk-account estimate.** Email-domain analysis is decisive: **10,783 of 12,321 users
(87.5%)** register on recognised Polish/Russian disposable-mail networks, e.g.
`nameofname.pw` (1,168), `topserwiss.opole.pl` (1,046), `topserwis.kalisz.pl` (783),
`zbl74.pl` (685), `topserwiss.eu` (685), `servicesp.bid` (647), `topserwiswww.eu` (611),
`imapserwer.wroclaw.pl` (394), `serpop.*`, `promailpremium.*`, `accountmail.*`,
`fast-mail.pw`, `coupon.surf`, `xps-dl.xyz`, etc. Only **1,129** users are on mainstream
providers (Gmail 563, GMX 172, o2 96, Onet 76, Interia 46, Yahoo 40, …); the remaining
~400 are small/company domains. **(Inference: a genuine human base of roughly 1,000–1,500,
with the account table dominated by spam-bot registrations.)** Corroborating artefacts:
222 `u_name` values longer than 60 characters (name-stuffing), and usernames such as
`adrian,evan,jordan,andrew,taylor,gianna,...`.

Cohort behaviour confirms the split:

| created year | users | on temp domains | own a company | sell ≥1 item | verified | Android (`platform=2`) |
|---|---:|---:|---:|---:|---:|---:|
| 2018 | 3,363 | 2,423 | **131** | **400** | 320 | 266 |
| 2019 | 6,447 | 6,150 | 0 | 8 | 1 | 0 |
| 2020 | 1,432 | 1,349 | 0 | 3 | 5 | 5 |
| 2021 | 877 | 777 | 0 | 2 | 3 | 3 |
| 2022 | 37 | 16 | 0 | 0 | 0 | 0 |
| 2023 | 99 | 68 | 0 | 1 | 0 | 0 |
| 2024–2026 | 66 | 0 | 0 | 9 | 0 | 0 |

The 2019–2021 cohorts (8,756 accounts, 94% temp domains) produced **zero companies** and
**one verified account** — they are inert spam signups, not users.

### 3.2 Flags, completeness, duplicates
- `u_status`: **1 (active) = 12,320**, 0 = 1. `login_status`: 1 = 12,193, 0 = 128.
- `u_verify` (verification flag): set for **329** users; 11,992 NULL/empty. Values are
  base64-encoded numeric ids (e.g. `MTE1MDc1Nzk2NA==` = `1150757964`).
- `bedge` (badge/premium flag): **0 for all 12,321 users** — feature exists, never used.
- `platform`: 0 = 11,979, 2 = 274, 1 = 68. `u_fb` = 1 for 82 users (Facebook sign-in).
- `adi_num_invites`: `'Unlimited'` for all 12,321.
- Empty `u_email`: **0**; **duplicate emails: 0** (12,321 distinct). The `u_email` index is
  a non-unique `KEY`, so uniqueness is only de-facto.
- Empty `u_firstnm`: 8, `u_lastnm`: 12, `u_phone`: 67, `u_country`=0: 64.
- Profiles are bare: `u_city` empty for **12,198**, `u_image` set for only 183,
  `cover_img` for 79, `u_wrkemail` for 120.
- `u_country` = **224 (United States) for 11,630 users (94%)**, although the population is
  clearly South-Asian/global — 224 is effectively a default, so country data is unreliable.
- `u_pass`: 12,257 × 32-hex **MD5**; 64 empty (social-login accounts). Weak MD5 hashes of
  `123456` and `12345678` are present. (`platform`/`u_fb` suggests social signups for the
  empties.)
- `remember_token` set for 51; `reset_password_code` set for 10 (see §7).

### 3.3 Companies
`tbl_companydet` = **6,467 rows**, one per `u_id`, but:
- only **131** of those `u_id`s exist in `users` — **6,336 rows (98%) are orphaned** to
  deleted accounts;
- only **277** rows have a non-empty `c_name`; **6,190 have no company name**;
- 6,398 have `c_city`, 6,371 have `about`, but only 228 address, 261 phone, 227 website,
  41 logo.
**(Inference: company records were auto-created as near-empty stubs at registration; the
named, filled-in entities are a few hundred.)**

### 3.4 Products
`tbl_item` = **924 rows**, sellers `i_userid` 503–24,383:
- **all 924 sellers exist in `users`** (0 orphan items);
- **all 924 have `img1`** (images present); 31 also have `img6–img8`; `tbl_item_images`
  is empty, so no separate image pool;
- `i_status` = 1 for all; `i_name` never empty; `popularity` max **88,769**;
- `i_crdate` 2015-05-08 → 2026-11-16, with creation peaking in 2015:
  2015 = 380, 2016 = 222, 2017 = 134, 2018 = 137, 2019 = 19, 2020 = 5, 2021 = 6,
  2023 = 2, 2024 = 3, 2025 = 3, 2026 = 13.

### 3.5 Orphans across the schema
| Relationship | Orphan measure |
|---|---|
| `tbl_companydet.u_id` → `users.u_id` | **6,336 / 6,467** missing |
| `tbl_follower` edges | 2,660 edges from missing users, 5,158 edges to missing users; only **1,387** edges have both ends alive |
| `tbl_notification.noti_to` | 37,345 / 76,636 point at missing users (5,358 `noti_from` also missing) |
| `tbl_chat_data.Userid` | 955 / 1,243 users missing |
| `forum_discussion.user_id` | 94 / 104 authors missing |
| `tbl_review` | 9 / 18 `re_from`, 17 / 18 `re_to` alive (1 orphan recipient) |
| `tbl_item.i_userid` | 0 orphan (all sellers alive) |

`tbl_follower` has **0 self-follows**. Reviews span 2015-06-22 → 2023-04-15 (18 total).

---

## 4. Growth history: 2018-09-16 vs 2026-12-09

**The table set is byte-for-byte identical (206 tables) — nothing was added or removed in
eight years.** Only rows differ. The most important change is a **mass account purge
followed by a re-registration wave**:

- 2018: 11,413 users (`u_id` 495–12,458).
- 2026: 12,321 users, but **only 394 of the 2018 `u_id`s survive**; **11,019 accounts were
  deleted**, and **11,927 new ids** (up to 24,385) were created.
- Email overlap is likewise tiny: 446 shared addresses, 10,963 lost, 11,875 new.
- Company owners: **6,457 of 6,467** company rows belong to the *deleted* 2018 cohort —
  which is exactly why companies are orphaned today.
- The 394 surviving ids and 423 product sellers overlap almost exactly (394 of 423 sellers
  are 2018 survivors; 29 are post-2018 ids).

Row deltas (2018 → 2026):

| table | 2018 | 2026 | Δ |
|---|---:|---:|---:|
| users | 11,413 | 12,321 | +908 (net; 11,019 deleted, 11,927 added) |
| tbl_item | 905 | 924 | +19 |
| tbl_companydet | 6,468 | 6,467 | −1 |
| tbl_follower | 7,761 | 7,867 | +106 |
| tbl_notification | 77,230 | 76,636 | **−594** (purged with users) |
| forum_discussion | 111 | 104 | −7 |
| tbl_review | 16 | 18 | +2 |
| tbl_subcat | 1,012 | 1,755 | +743 |
| cometchat | 2,558 | 2,563 | +5 |
| wp_options | 449 | 452 | +3 |

**Did activity continue after 2019? Essentially no.**
- `tbl_notification` last row **2018-08-18**; yearly 2015 = 47,313, 2016 = 27,839,
  2017 = 1,222, 2018 = 262, then nothing.
- CometChat messages: 2017 = 2,119, 2018 = 439, 2019 = 5, then nothing.
  `cometchat_status` last-seen: 2017 = 6,092, 2018 = 7,414, 2019 = 31, 1970/zero = 627.
- Follows: 2015 = 2,675, 2016 = 1,681, 2017 = 2,954, 2018 = 408, 2019 = 26, then a slow
  trickle (2020 = 24, 2021 = 6, 2022 = 67, …).
- Products: almost all `i_crdate` ≤ 2018.
- `adiinviter` invites: 1,503 issued in 2018, 2 in 2017.
- The 2019–2021 signup surge (8,756 accounts) generated almost no content — it is the spam
  wave, not a growth story. Post-2021 signups (2022–2026, ~202) are a tiny trickle,
  consistent with lingering bot traffic.

So the real product lifecycle is **2015 → mid-2018**, a steep decline into 2019, and a
frozen, mostly-spam-populated database thereafter. The 2019-01 pivot to "users created"
numbers is misleading: those accounts are disposable-domain shells.

---

## 5. The Android / mobile app footprint

Two mobile mechanisms are visible, both old and effectively dead:

1. **Custom APNs push framework** (§1B). Evidence:
   - `servers` (4 rows) = Apple gateway URLs: `ssl://gateway.sandbox.push.apple.com:2195`,
     `ssl://gateway.push.apple.com:2195`, and the two feedback servers on `:2196`.
   - `certificates` (1 row): `CertificateName='ishto- Development'`,
     `KeyCertFile='IshtoCertProd.pem'`, **`Passphrase='ishto'`** (plaintext),
     `CertificateTypeId=1`.
   - `certificatetypes` (4), `certificateserver` (1, maps cert 1 to production server 2).
   - `appdevices`: **1 row**, added **2013-12-16**, `LaunchCount=2`.
   - `devices`, `feeds`, `feeddevices`, `appdevicesubscriptions`: **all 0 rows**.
   - `messagequeue`: **293 rows**, 2014-11-26 → 2015-02-28, all `Status=0`
     (undelivered), messages literally `'Test'`, `CertificateId=1`, 248 distinct
     `DeviceId`. So the push queue was tried in 2014–15 and abandoned with unsent test
     messages.
   - `tbl_push_notifications`: **97 rows**, 2015-10-17 → 2016-11-30, containing admin
     broadcast copy ("We would love to see you back on Ishto!…"). This is the *content*
     of pushes, separate from the APNs queue.

2. **In-app identity/device fields on `users`**: `device_id` (333 users), `platform`
   (0 = web 11,979; 1 = 68; 2 = 274), `u_fb`, and `tbl_chat_data.device_type`
   (1 = 234, 2 = 1,009). **(Inference: platform 2 / device_type 2 = Android, 1 = iOS or
   web; the bulk of chat state is Android.)** `tbl_chat_data` holds one JSON transcript
   per user (`chat_jsn`, max 65,535 bytes) with XMPP JIDs such as
   `kishan@ip-104-238-116-236.secureserver.net` — i.e. the app's native chat was an
   XMPP/ejabberd backend, distinct from CometChat.

**Verdict:** the mobile API surface (device registration, push queue, APNs certs, per-user
chat JSON) is fully populated only for **2013–2016**, with the newest push copy in
2016-11. The mobile backend is not in active use.

---

## 6. What the schema reveals about product behaviour (not visible in code)

- **Premium / badge system was designed but never switched on.** `users.bedge` (int) is 0
  for every user; `messagequeue.Badge` and `users.pnoti_alrt`/`alrt`/`persnl_det`
  notification-preference flags exist. Inferred: an intended paid "badge/premium" tier and
  notification preferences, unused.
- **Invitation growth loop.** `adiinviter` (1,505 rows): status `invitation_sent` = 1,496,
  `blocked` = 9; `service_used` = gmail (1,501), yahoo (2), manual_inviter (2); all
  `type='Webmail'`; issued in 2018. `users.adi_num_invites` defaults to `'Unlimited'`.
  AdiInviter Pro (a commercial address-book importer) was wired in to drive invites at
  launch. `adiinviter` also stores third-party OAuth keys (see §7).
- **Product taxonomy is Alibaba-style and country-scoped.** `tbl_category` (41 rows) uses
  `cntry_id` (99 = India, 0 = global) and `c_status` to enable/disable categories;
  `tbl_subcat` has **1,755 rows** (758 under "Agriculture" alone), created 2015–2019 —
  a large import that was never matched by real listings (only 924 items).
  `tbl_category_country` (395 rows) maps categories to countries. `tbl_interest`
  (Agent/Selling/Buying/Manufacturing/All) and `tbl_region` (South/North) define
  buyer/seller role and region; note there is **no `users.interest` column**, so these
  are standalone lookup tables.
- **3-dimensional supplier rating.** `tbl_review` scores `re_quality`, `re_quanity`
  (typo for quantity), `re_resp` (responsiveness) and a computed `re_avg` — a
  trade/supplier trust model, not a generic star rating. Only 18 reviews exist.
- **A dedicated "investor" lead funnel exists.** `tbl_investor` (32 rows: `i_fname`,
  `i_lname`, `i_subject`, `i_email`, `i_mobile`, `i_description`) is a separate
  fundraising/partnership form, filled mostly with spam ("Get a POSTFUNDING video…").
  Distinct from `contact_us` (66 rows of junk test messages).
- **Moderation primitives.** `tbl_spam` (44 reports, `by`/`to`/`status`), `block_user`
  (6 rows), and `tbl_feedbk` with `ftype` comment `1=>Apparel, 2=>Complain`.
- **Admin broadcast + site config.** `tbl_brdcastmsg` (1 row) and `tbl_push_notifications`
  are admin-authored broadcast mechanisms; `tbl_sitename` holds logo/title — and its
  `Site_title` is literally **`test11`**, i.e. a test value shipped to production.
- **Three separate chat systems were built**: CometChat (`cometchat*`), the XMPP JSON
  store (`tbl_chat_data`), and a trivial `ishto_chat` (2 rows, file messages). This
  suggests repeated re-platforming of chat.
- **`migrations` table lists 7 migrations**, but the repo's `database/migrations/` contains
  only 2 files. The 5 missing ones (`create_categories_tbl`, `create_tags_tbl`,
  `create_discuss_tbl`, `create_comments_table`, `add_filed`, `table_answer_form`, all
  2017-05) are recorded as run but their source files are gone — confirming the schema is
  manual and partly unreproducible.

---

## 7. Data risks

### 7.1 PII present (plaintext)
- **`users`**: `u_firstnm`, `u_lastnm`, `u_name`, `u_email`, `u_wrkemail`, `u_phone`,
  `u_addr`, `u_city`, `u_zip`, `u_country`, `u_image`, `cover_img`, social ids
  (`fb_id`, `t_id`, `l_id`, `g_id`). 12,321 people.
- **`tbl_companydet`**: company names, addresses, phones, emails, contact person.
- **`tbl_investor`**: 32 full names, emails, mobile numbers, free-text pitches.
- **`contact_us`**: 66 name/email/message rows (mostly junk).
- **`adiinviter`**: ~1,500 recipient email addresses plus sender usernames.
- **`cometchat` (2,563)** and **`tbl_chat_data.chat_jsn` (1,243 × up to 64 KB)**:
  full private chat transcripts, including XMPP JIDs and referenced image filenames
  (e.g. `CROPPED-Scan0136.jpg`). This is the most sensitive content in the DB.
- **`wp_users` / `pbb_users`**: emails and hashes (see below).

### 7.2 Password hashing — mixed and weak
- **Laravel app `users.u_pass`: unsalted MD5** (32 lowercase hex). 12,257 of 12,321 rows;
  64 empty (social accounts). Verified format on every non-empty row; common MD5s of
  `123456` and `12345678` are present. **This is not Laravel `Hash`/bcrypt — it is legacy
  `md5()` and trivially crackable.**
- **`admin.password`**: also unsalted MD5
  (`f152c5feebce769275a979689de7c9b5`), user `admin`, email `dmokariya@hotmail.com`.
- **`wp_users.user_pass`**: WordPress phpass (`$P$BOAG...`).
- **`pbb_users.user_password`**: bcrypt (`$2y$10$...`).
So three different hashing schemes coexist; the first-party app is the weakest.

### 7.3 Plaintext tokens / secrets stored in tables
- **`certificates.Passphrase = 'ishto'`** in clear text, next to
  `KeyCertFile = 'IshtoCertProd.pem'` (the `.pem` itself is a file, not in the DB).
- **`adiinviter_settings`** stores third-party **OAuth consumer keys/secrets in plaintext**:
  Google (`google_consumer_key/secret`), Twitter, Yahoo, Hotmail/Outlook, Eventbrite — e.g.
  a Google OAuth client secret and a Yahoo consumer secret are readable in the dump.
- **`users.reset_password_code`**: 10 rows store 20-char hex reset tokens in clear text
  (not hashed). **`users.remember_token`**: 51 plaintext "remember me" tokens.
- `wp_options` contains a serialized `active_plugins` list (13 plugins) and any plugin
  options; `pbb_config` holds the forum cookie name/server config (no secret observed, but
  `auth_method=db`).

### 7.4 Exposure notes
- The dump holds **live credential material** (MD5 passwords, OAuth secrets, APNs
  passphrase, reset/remember tokens) and must never be committed or pushed; `.env` is
  gitignored but this SQL export is a separate, equally sensitive artefact.
- `admin` table has exactly one account and a weak MD5 password — a single point of
  compromise for the legacy back-office.

---

## Appendix A — exact figures used
- Tables: 206 total; 94 non-empty; 112 empty.
- users id range 503–24,385; AUTO_INCREMENT 24,386.
- created_at: min `2018-09-16 00:00:00`, max `2026-11-24 00:30:04`.
- Temp-domain users 10,783 (87.5%); mainstream 1,129; other ~409.
- 2018→2026 user-id retention: 394 shared, 11,019 deleted, 11,927 new.
- Products: 924 rows, 423 sellers, 924 with `img1`.
- Companies: 6,467 rows, 131 owned by live users, 6,336 orphaned, 277 named.
- Notifications: 76,636, all `noti_read=0`, last `2018-08-18 12:33:25`.

# Ishto — application review

Reviewed: 2026-12-09, from the recovered snapshot at `/Users/dinesh/Documents/Apps/Ishto-archive`.
Scope: `app/`, `resources/views/`, `config/`, `composer.json`, `package.json`, `gulpfile.js`,
the front-end JS in `public/assets/script/`, and read-only schema checks against
`data/mysql_backup/ishto.sql.gz` (schema only — row data is another agent's scope).
Out of scope per instructions: `vendor/`, `public/upload(s)/`, `public/cometchat*/`,
`public/blog/`, `public/forum/`, `public/admin/`, `public/MPDF53/`.

Method: static reading only. Nothing was executed (no PHP/composer on this machine), so
everything below is "as written". Where behaviour depends on runtime or data I say
**inference**. Line numbers are 1-based and refer to the file named immediately before them.

---

## 0. Executive summary

Ishto is a Laravel 5.2 CRUD web app that wraps a fairly rich B2B social-graph data model
(users → companies → products → follows → reviews → Q&A → chat) in a ThemeForest skin.
The data model is the only substantial asset. The application layer is thin, repetitive and
in several important places non-functional: signup verification is cosmetic, first-time
Facebook/Google signup throws a PHP notice (500) after creating the account, the
"add product" photo path cannot carry filenames, company profiles are write-only and their
edit UI is unreachable, chat exists twice and neither is wired to Laravel, and the
`/products`, `/user/*`, `/discuss` pages issue thousands of queries per request.

Rough size: **168 route lines, ~2,800 lines of controllers, 15 Eloquent models (~450 lines),
58 Blade files (~7,700 lines)**, and 1,638 lines of hand-written jQuery that drives the whole
front end (`public/assets/script/global.js`). Two other web apps live beside it in `public/`
(a hand-written PHP admin panel and a CometChat 6.6.8 install), plus a phpBB and a WordPress
that are not referenced by the Laravel app at all.

---

## 1. What the product is (for a non-technical reader)

Ishto is a free social network and online showcase for wholesalers, importers and exporters.
A trader signs up, gets a public profile page and a company record, and uploads photos and
descriptions of the goods they deal in. Other traders can search or browse those products,
follow the people behind them, leave a 3-part "trust" review (responsiveness, quality,
quantity), and ask or answer business questions on a public Q&A board. A "timeline" page shows
what the people you follow have posted, reviewed or followed. The site also offers a chat
button on every profile and product so two traders can talk directly, plus marketing extras
(invite by email/SMS, a "get the app" SMS, a demo video, ads). Content is heavily SEO-tagged so
each profile and product page reads like a mini catalogue page — the pitch being "a free
online brochure plus the industry's social graph". The company behind it is Ishto FZE (Dubai);
the site data runs from 2015 to roughly 2025 and is effectively frozen.

---

## 2. Feature inventory

Status legend: **complete** = implemented end-to-end and looks usable; **half-built** = core
path exists but a significant piece is missing, stubbed or unreachable; **abandoned** = code or
UI remains but the feature is clearly switched off / superseded. "Verified" is always by code
reading.

### 2.1 Accounts & authentication

| Feature | What it does | Where | Status |
|---|---|---|---|
| Email signup | Name, country, phone, email, password → user row, auto-login, welcome email | `app/Http/routes.php:115`; `app/Http/Controllers/Auth/AuthController.php:305-368`; forms `resources/views/index.blade.php:88-175`, `resources/views/signup.blade.php:27-104`; JS `public/assets/script/global.js:599-657` | complete (with caveats) |
| Login | Email + MD5 password → `Auth::loginUsingId` | `routes.php:116`; `AuthController.php:378-412`; JS `global.js:659-721` | complete |
| Forgot / reset password | Mails `/reset/password/{id}/{code}`, code = `md5(email).time()` | `routes.php:117-119`; `AuthController.php:414-495`; view `resources/views/auth/passwords/reset.blade.php` | complete, no expiry, no throttling |
| Social login (FB/Twitter/LinkedIn/Google) | HybridAuth 2.6; matches `fb_id`/`t_id`/`l_id`/`g_id`, else creates a user immediately | `routes.php:99-102`; `AuthController.php:77-303` | half-built — first-time FB/Google signup 500s at `AuthController.php:130` and `:297` (`$input` never defined) |
| Email verification | Mails a 6-digit code | `routes.php:122`; `app/Http/Controllers/CommonController.php:94-119` | abandoned — the code is **returned in the JSON response** (`CommonController.php:113`) and the UI is commented out (`resources/views/layouts/default.blade.php:196-236`) |
| Phone (SMS) verification | Twilio SMS with a code | `routes.php:123`; `CommonController.php:121-149` | abandoned — code returned to client (`:140`); OTP UI commented out in `layouts/default.blade.php:200-209` and `editProfile.blade.php:54-65` |
| reCAPTCHA | Widget on signup | `index.blade.php:160,617`; `signup.blade.php:87,136` | abandoned — no server-side verification anywhere in `app/` |
| Logout | HybridAuth `logoutAllProviders` + `Auth::logout` + session flush | `routes.php:105`; `AuthController.php:497-529` | complete |
| Laravel default auth | `Route::auth()` registers `/register`, `/password/reset`, etc. | `routes.php:14` | abandoned/broken — `/register` renders `auth/register.blade.php`, which extends the missing `layouts.app`; the whole block is shadowed by the custom routes |

### 2.2 Profiles & companies

| Feature | What it does | Where | Status |
|---|---|---|---|
| Public profile | Avatar, city/country, follow/message buttons, 3 products, 4 reviews, 4 followers, 4 following | `routes.php:21`; `HomeController.php:343-386`; `resources/views/userDetail.blade.php` | complete visually, but the "Info" block is an empty div (`userDetail.blade.php:110-120`) |
| Profile tabs | `/user/{name}/products`, `/reviews`, `/followers`, `/following` | `routes.php:22-25`; `HomeController.php:395-517` | complete |
| Edit personal info | Modal form → `updateProfile` | `routes.php:70,73`; `HomeController.php:695-705, 752-904`; view `editProfile.blade.php` | **unreachable** — no element in any view carries class `edit_profile`; only the JS handler exists (`global.js:1248-1262`) |
| Edit business info | Modal → `updateBusiness` (upsert into `tbl_companydet`) | `routes.php:72,75`; `HomeController.php:733-743, 956-1004`; view `editProfileBusiness.blade.php` | **unreachable** — no `.edit_business` trigger exists; and company data is never rendered anywhere (`grep c_name` in views returns only the edit form) |
| Change password | Modal from header dropdown | `routes.php:71,74`; `HomeController.php:714-724, 913-947`; `layouts/header.blade.php:93-95` | complete, but no ownership check (see §5.6) |
| Company logo / cover image | Upload paths exist | `editProfile.blade.php:113-140` (commented out), `HomeController.php:870-890` | abandoned |
| Username | Generated once at signup (`first+last+rand`) and never editable | `AuthController.php:531-543` | half-built — can degrade to just a number for single-word names |

### 2.3 Product showcase

| Feature | What it does | Where | Status |
|---|---|---|---|
| Category browse | Category tree + country filter, 24/page | `routes.php:18`; `HomeController.php:200-269`; `resources/views/products.blade.php` | complete |
| Product page | Gallery (up to 8), description, category breadcrumbs, seller card, "suggested products" | `routes.php:20`; `HomeController.php:305-334`; `productDetailView.blade.php` | complete, but every "suggested" tile links to the **current** product (`productDetailView.blade.php:164,174`) |
| Product modal | Same detail in an AJAX modal from lists/search | `routes.php:19`; `HomeController.php:278-296`; `productDetail.blade.php`; `global.js:297-351` | complete |
| Add product | Name, category, subcategory, description, up to 8 photos | `routes.php:78-79`; `HomeController.php:559-686`; `addProduct.blade.php`; upload via `routes.php:134` → `CommonController.php:24-49` | **half-built / likely broken** — see §3.5 |
| Edit / delete product | — | no route or controller method exists | **missing** |
| Thumbnails | 3 sizes generated on upload (250×188, 300×300, 100×100) | `HomeController.php:642-672` | complete |
| Bulk re-thumb / re-avatar | `/productThumb`, `/userThumb` re-scan the upload dirs | `routes.php:146-147`; `HomeController.php:1304-1393` | works, unauthenticated maintenance endpoints |
| "Popularity" score | Integer on `tbl_item`, incremented on list/modal/detail views | `helpers.php:52-67`; `HomeController.php:60,292,330,1480-1487` | half-built — partly fake (`rand(4,12)` daily for every product) and silently disabled on the catalogue page (`HomeController.php:264` reads a paginator property that does not exist) |

### 2.4 Discovery & search

| Feature | What it does | Where | Status |
|---|---|---|---|
| Home / discover | 8 random products + 8 random users (logged-out) or a "get started" checklist (logged-in) | `routes.php:16`; `HomeController.php:43-68`; `index.blade.php`, `afterLoginIndex.blade.php` | complete |
| Typeahead | Live product + people suggestions in the header | `routes.php:141-142`; `HomeController.php:1175-1241`; `layouts/header.blade.php:114-215` | complete, SQL-injectable, breaks when there are 0 hits (sparse array → JSON object) |
| Search page | `/search/{products\|people}/{q}` with infinite scroll | `routes.php:143`; `HomeController.php:1250-1294`; `search.blade.php`, `searchScroll.blade.php` | complete, 12/page, no total count |
| Country filter | Filters categories and products by the seller's country | `HomeController.php:217-248`; `products.blade.php:159-305` | complete |
| "Recommended" | — | random `orderByRaw("RAND()")` only (`HomeController.php:50,56,313`) | **missing** (randomisation stands in for recommendation) |

### 2.5 Q&A / discuss

| Feature | What it does | Where | Status |
|---|---|---|---|
| Discussion list + search | Paginated list, POST title search, category/tag filters | `routes.php:42-46`; `ForumController.php:53-85`; `forum/index.blade.php` | complete |
| Ask a question | Title, category, tags[], CKEditor description | `routes.php:54-55`; `ForumController.php:221-250`; `forum/start-discussion.blade.php` | complete |
| Thread page | Question, answers, comments, view counter | `routes.php:48`; `ForumController.php:87-96`; `forum/discussion-details.blade.php` | complete, but bad slug = 500 (`ForumDiscussion.php:54`) |
| Answer / edit / delete answer | POST forms + per-answer modals | `routes.php:60-62`; `ForumController.php:176-219` | complete, **no ownership checks** |
| Edit / delete discussion | Same | `routes.php:56-58`; `ForumController.php:116-156`; `forum/editDiscussion.blade.php` | complete, **no ownership checks** |
| Comments on a thread | Flat comments (`step_id` always 0) | `routes.php:67`; `ForumController.php:158-174`; `Comment.php:21-28` | complete |
| My posts / my answers | Lists by current user | `routes.php:64-65`; `ForumController.php:98-114`; `forum/answerList.blade.php` | complete |
| Moderation, votes, subscriptions, notifications | — | none | **missing** |

### 2.6 Social graph & feed

| Feature | What it does | Where | Status |
|---|---|---|---|
| Follow / unfollow | Inserts/deletes `tbl_follower` row | `routes.php:138`; `HomeController.php:1067-1095`; `global.js:1434-1531` | works, but the endpoint is **unauthenticated and takes both ids from the URL** |
| Followers / following lists | 40/page, with follow buttons + counts | `HomeController.php:470-517`; `userFollowers.blade.php`, `userFollowing.blade.php` | complete |
| Follower counts | Appended to every `User` serialisation | `User.php:31-53` | complete (2 queries per user — see §5.4) |
| Timeline | SQL `UNION` of products, reviews and follow events from people you follow, 10/page, infinite scroll | `routes.php:82`; `HomeController.php:77-153`; `timeline.blade.php`, `timelineScroll.blade.php` | complete but fragile (`HomeController.php:101-127`) |
| Suggestions / mutual connections / blocking | — | none | **missing** |

### 2.7 Chat

| Feature | What it does | Where | Status |
|---|---|---|---|
| CometChat (v6.6.8) | Third-party PHP chat, loaded on every page; "Message" calls `jqcc.cometchat.chatWith(id)` | `layouts/head.blade.php:9`, `layouts/footer.blade.php:207-208`; `userDetail.blade.php:425-427`; `productDetailView.blade.php:291-293` | complete but a **separate product** with its own DB; "Exhibition"/Chat nav items are commented out (`layouts/header.blade.php:30-33`) |
| Embedded chat page | `/cometchat/cometchat_embedded.php` | `chat.blade.php` (unused view) | abandoned view |
| React chat SPA | `/user/chat/{u_id}` serves a prebuilt 2017 React bundle | `routes.php:30`; `HomeController.php:526-528`; `resources/views/chat/index.blade.php`; bundle `public/assets/chat/static/js/main.aa741e5e.js` | **abandoned** — the bundle points at `ec2-52-77-15-11.ap-southeast-1.compute.amazonaws.com:3000`, a dead host; the route is not linked from the nav |
| Laravel-native messaging | `ishto_chat`, `tbl_chat_data` tables exist | no controller/model code at all | **missing** |

### 2.8 Reviews / feedback

| Feature | What it does | Where | Status |
|---|---|---|---|
| Leave a review | 3 star ratings (mislabeled in UI) + text, one per reviewer/target pair | `routes.php:85,88`; `HomeController.php:1104-1166`; `addReview.blade.php`; `global.js:1533-1600` | complete. UI labels are Trustworthiness/Quality/Reliability (`addReview.blade.php:9,15,21`) but columns are `re_resp`/`re_quality`/`re_quanity` and timeline labels them Responsiveness/Quality/Quantity (`timelineScroll.blade.php:67-69`) |
| Show rating | Star widget, average rounded | `userDetail.blade.php:214-216`; `userReviews.blade.php` | complete |
| Edit / delete / report / reply | — | none | **missing** |
| Contact us | Stores in `contact_us` + mails two addresses | `routes.php:39`; `HomeController.php:1013-1058`; `ContactUs.php` | complete but `phone`/`subject` are not fillable (`ContactUs.php:11`), so they are silently dropped |

### 2.9 Notifications

| Feature | What it does | Where | Status |
|---|---|---|---|
| "X visited your profile" email | Sent once per visitor per session | `routes.php:91`; `HomeController.php:1498-1520`; `emails/profileVisit.blade.php` | complete (spammy; hard-coded dev address at `:1512`) |
| "X viewed your products" email | Same | `routes.php:94`; `HomeController.php:1531-1554` | complete |
| Welcome email | On signup, from `email_templates` | `helpers.php:36-50` | complete |
| 3-day intro email (cron) | Iterates new users | `routes.php:162`; `HomeController.php:1446-1469` | **broken** — `$u['u_lasttnm']` typo at `:1460` raises a notice → 500 before any mail is sent |
| Web push (OneSignal) | SDK initialised on every page | `layouts/footer.blade.php:165-175` | abandoned — no server-side call anywhere in `app/` |
| In-app notification centre / unread badge | — | `users.bedge` column only | **missing** |

### 2.10 Admin

No admin routes, controllers or views exist in the Laravel app (`routes.php` is the full
surface). The admin panel is a **separate hand-written PHP application** in `public/admin/`
(≈63 scripts per `docs/ARCHITECTURE.md`), reading the same MySQL database with its own
`admin` table (`username`, `password`, `status`). It is outside this codebase and outside this
review; anything rebuilt will have to re-create or replace it.

### 2.11 Static / marketing pages

| Page | Route | View | Notes |
|---|---|---|---|
| Terms | `routes.php:34` | `terms.blade.php` | static copy |
| Privacy | `routes.php:36` | `privacy.blade.php` | static copy |
| FAQ | `routes.php:35` | `faq.blade.php` | static copy |
| Community guidelines | `routes.php:33` | `community.blade.php` | static copy |
| How it works | `routes.php:151` | `howItWorks.blade.php` | static copy |
| 404 | — | `error404.blade.php` | returned manually by `HomeController` for unknown users |
| Get-app modal + SMS | `routes.php:26,126` | `getAppModal.blade.php` | Twilio SMS with the Play Store link (`HomeController.php:162-191`) |
| Demo video | `routes.php:27` | `videoModal.blade.php` | one YouTube iframe |
| Invite by email | `routes.php:154` | `InviteMail.blade.php` | `inviteEmail` sends a mail with **no invite token or tracking** (`HomeController.php:1596-1629`) |
| Invite by contacts (AdiInviter Pro) | `routes.php:167-169` | `adiinviter.blade.php`, `public/find_friends/` | third-party 2017 script, `include`d from disk (`AdiInviterController.php:12`) |
| Test endpoints | `routes.php:17` (`/test` → `'ddd'`) | — | debug leftovers |
| Server-root junk | — | `public/phpinfo.php`, `public/info.php`, `public/test.php`, `public/isttest.php` | `phpinfo()` publicly reachable |

Unused views (no reference from any controller): `welcome.blade.php`, `cookies.blade.php`,
`chat.blade.php`, `productScroll.blade.php`, `productCategoryScroll.blade.php`.

### 2.12 Third-party services actually wired in

| Service | Where configured | Where used | State |
|---|---|---|---|
| Twilio SMS | `config/twilio.php`, `TWILIO_*` in `.env.example`; alias `Twilio` in `config/app.php` | `HomeController.php:181`, `CommonController.php:139` | live (get-app SMS, verification) |
| HybridAuth 2.6 (FB/Twitter/LinkedIn/Google) | `composer.json`; keys inline in `AuthController` from `env()` | `AuthController.php:77-303` | live, first-signup bug on FB/Google |
| SMTP / SES mail | `config/mail.php` | every `Mail::send` | live |
| Pusher (websockets) | `config/broadcasting.php:16-39` (default `pusher`) | nothing in `app/` broadcasts or listens | **abandoned config** |
| Mailgun / SES / SparkPost / Stripe | `config/services.php:17-36` | nothing in `app/` uses them | **abandoned config** |
| OneSignal push | app id in `layouts/footer.blade.php:169-175`; `public/OneSignalSDK*` | no server-side call | **abandoned** |
| CometChat 6.6.8 | `public/cometchat/`; `layouts/head.blade.php:9`, `layouts/footer.blade.php:207-208` | `jqcc.cometchat.chatWith()` in 6 views | live but external product |
| React chat API (AWS EC2) | bundle `public/assets/chat/static/js/main.aa741e5e.js` | `/user/chat/{u_id}` | **dead endpoint** |
| AdiInviter Pro | `public/find_friends/`, `app/Http/Controllers/AdiInviterController.php` | `/find-friends` | abandoned (2017) |
| reCAPTCHA | `index.blade.php:160,617`, `signup.blade.php:87,136` | none server-side | **stub** |
| Google Analytics / AdSense / Tawk.to / AddThis | `layouts/footer.blade.php:177-211`, per-view ad blocks | front end only | live |
| phpBB, WordPress, mPDF | `public/forum/`, `public/blog/`, `public/MPDF53/` | not referenced by Laravel routes (footer links to `blog.ishtoapp.com`) | **legacy, disconnected** |

---

## 3. Main user journeys, end to end

### 3.1 Signup (email)

1. Visitor lands on `/` (`routes.php:16` → `HomeController.php:43`). If logged out, the page
   renders an inline signup form (`index.blade.php:88-175`) with a reCAPTCHA widget and a
   country `<select>` filled from the globally shared `$countries`
   (`AppServiceProvider.php:17-18`).
2. Submit → `#signUp` handler posts the serialised `#registerForm` to `/registerUser`
   (`global.js:599-628`). CSRF is supplied by a global `$.ajaxSetup` header
   (`global.js:27-31`), not by a token in the form.
3. `AuthController::registerUser` (`AuthController.php:305-368`) validates
   first/last/country/email/phone/password (password only `required` — no length, no
   confirmation), builds `u_name` from `random_username`, `u_uniqid` from
   `getUserUniqueId`, stores `u_pass = md5($password)` (`:332`), sets `u_status = 1`,
   optionally copies a `fb_id`/`t_id`/`l_id` posted from the form, creates the user,
   logs them in (`:355`), sends the welcome email (`:360`) and returns
   `{result:'success'}`.
4. JS reloads the page; the visitor is now logged in and sees `afterLoginIndex`.

Where it breaks / is stubbed:

- **No verification is enforced.** `phone_verified` is posted but never read
  (`index.blade.php:137`); nothing calls `verifyEmail`/`verifyPhone`.
- **reCAPTCHA is decoration** — the widget renders but `registerUser` never checks
  `g-recaptcha-response`.
- Password policy and confirmation are weaker than on the change-password screen
  (`HomeController.php:918-920` requires `confirmed`).
- `AuthController::create()`/`validator()` (`:55-75`) are dead Laravel boilerplate that would
  write `name/email/password` columns the real `users` table does not have.
- `/register` (registered by `Route::auth()` at `routes.php:14`) still exists and renders
  `auth/register.blade.php`, which `@extends('layouts.app')` — a layout that does not exist
  (`resources/views/layouts/` has only default/head/header/footer). That URL 500s.

### 3.2 Email / SMS verification (as designed, then abandoned)

1. The commented-out UI (`layouts/default.blade.php:196-209, 223-236`) would have called
   `/verfiyEmail` (`routes.php:122` — note the misspelling) and `/verfiyPhone`.
2. `CommonController::verifyEmail` (`:94-119`) mails a 6-digit code **and returns the same
   code in the JSON body** (`:113`). `verifyPhone` does the same (`:140`).
3. Nothing stores `users.u_mcode`/`u_mvcode` (columns exist) and nothing compares an entered
   code. The client-side handlers that would have done the comparison are also commented out
   (`global.js:789-812`).
4. Conclusion: the whole OTP flow was disabled before launch and only the endpoints survived.

### 3.3 Social signup / login

1. Buttons post nothing; they are `<button href=...>` and a JS handler does
   `window.location.href = $(this).attr('href')` (`global.js:592-597`), so the browser goes to
   `/fbAuth`, `/gAuth`, `/tAuth` or `/lAuth` (`routes.php:99-102`).
2. `AuthController::getLoginFacebook` (`:77-137`) builds a HybridAuth config inline, runs the
   OAuth dance, then:
   - existing `fb_id` → `Auth::loginUsingId`;
   - existing email → link `fb_id` to that account and log in;
   - otherwise → create a user row immediately with `u_status=1` and a random username
     (`:114-124`), then `Auth::loginUsingId`.
3. On success it redirects to `/`.

Where it breaks:

- **First-time Facebook/Google signup throws a 500.** `welcomeEmail($name, $input['email'], ...)`
  references `$input`, which is never defined in that method (`AuthController.php:130` and
  `:297`). The framework sets `error_reporting(-1)` and converts notices to exceptions
  (`vendor/.../HandleExceptions.php:31,58`), so the request dies **after** the user row is
  created and the session is authenticated. Users end on an error page with a half-made account.
- **The "complete your signup" flow is dead.** Every branch that used to flash
  `socialSignupUserData` is commented out (`AuthController.php:134,188,239,300`), so the
  pre-filled register popup (`layouts/default.blade.php:139-263`) can never appear.
- **Twitter users get `u_email = NULL`** (`:179`) and no password, so they can never use
  forgot-password; the schema allows it (`users.u_email` nullable) but every downstream
  "email the user" feature silently skips them.
- LinkedIn has no email-matching branch (`:218-240`), unlike FB/Google, so the same person can
  end up with two accounts.
- `Auth::loginUsingId` does not regenerate the session (the framework's `login()` does), and
  `ThrottlesLogins` is imported but unused.

### 3.4 Login and password reset

Login: header inline form or `/login` page (`HomeController.php:1563`) → `#signIn`/`#sLoginBtn`
→ `/loginUser` (`routes.php:116`) → `AuthController::loginUser` (`:378-412`) does
`where('u_email')->where('u_pass', md5(...))` then `loginUsingId`. No throttling, no
remember-me, no rehash-on-login.

Reset: forgot form → `/forgotUser` (`AuthController.php:414-446`) stores
`reset_password_code = md5(email).time()` and mails a link to
`/reset/password/{id}/{code}` → view → POST `/reset/{id}/{code}` → `resetPassword` (`:459-495`)
updates `u_pass = md5(...)`. The code never expires and is not single-use until the final
update, and the same reset column is shared by all sessions.

`POST /login` from `Route::auth()` is also live but broken by design: the framework trait
expects an `email`/`password` column pair and uses `Auth::attempt`, and the real table has
`u_email`/`u_pass` with MD5 hashes, so it can never authenticate.

### 3.5 Building a product showcase

1. Header "Add Product" (`layouts/header.blade.php:100-102`, only when logged in) →
   `/addProduct` (`routes.php:78` → `HomeController.php:559`) → `addProduct.blade.php`.
2. Category/subcategory/country are Select2 fields fed by `/getCountry`, `/getCategory`,
   `/getSubCategory` (`DropDownController.php:32-109`); categories are country-scoped
   (`getCategory` joins `tbl_category_country`).
3. Each photo is posted immediately by jQuery-File-Upload to `/uploadFile`
   (`addProduct.blade.php:241-321`; `CommonController::upload` at `:24-49`, which stores into
   `public/uploads/` and returns `{path, filename}`).
4. The `done` callback copies a hidden-input template into the form
   (`addProduct.blade.php:307`) and the form is submitted to `/insertProduct`
   (`global.js:1208-1246`).
5. `insertProduct` (`HomeController.php:570-686`) validates name/category/subcategory/
   description, requires at least one image, optionally writes the user's country, generates
   three thumbnails per image and renames the original into `upload/itm_image/`, then
   `Product::create` with `img1..imgN` and `i_status=1`.

Where it breaks:

- **The uploaded filenames never reach the form.** The hidden inputs are set on the template
  element (`addProduct.blade.php:304-305`), then a copy serialised at page load — with empty
  values — is inserted (`:241`, `:307`), and the template values are cleared again
  (`:312-313`). On submit `product_image[image]` is `['']`, `array_filter` empties it and the
  server answers `image_error` "Atleast one photo is required" (`HomeController.php:596-602`).
  *(Inference from JS + PHP reading; worth reproducing against the live DB before deciding.)*
- **Off-by-one on the server.** The loop starts at `$i = 1` (`:622`) while the array is
  0-indexed, so index 0 is skipped and only 7 of 8 slots can ever be filled; `img8` is unused
  even though the column exists.
- **Country rule is odd:** the country field is only required when `Auth::user()->u_country`
  is empty (`:580-582`), and choosing one silently rewrites the user's profile country
  (`:613-615`).
- **No edit, no delete, no draft/approval.** Once created, a product can only be changed in the
  DB/admin. `i_status` is hard-coded to `1` (`:610`).
- Recent rows in `tbl_item` (2020-2025) suggest products kept being created by some other
  client (mobile app/admin) while this web flow was broken *(inference)*.

### 3.6 Browsing and searching

- **Home** shows 8 random products and 8 random users (`HomeController.php:43-68`), each
  homepage render increments those products' popularity (`:60`) even though the user did not
  choose them.
- **Catalogue** `/products` (`:200-269`): category tree (country-aware), optional country
  filter, 24 per page, rendered server-side with pagination links
  (`products.blade.php:220-222`).
- **Product page** `/product/{id}/{cat}/{sub}/{name}` (`:305-334`): gallery with EasyZoom,
  8 "suggested" random products, seller card with follow + message.
- **Search**: header typeahead hits `/getSearchProducts/{q}` and `/getSearchPeople/{q}`
  (`:1175-1241`), which return max 4 hits and a synthetic 5th "See all results" row. Selecting
  a product opens the modal; selecting a person navigates (`layouts/header.blade.php:192-215`).
  "See all" goes to `/search/{type}/{q}` which renders an empty shell and fills it by AJAX
  (`search.blade.php:23-86`).
- Breaks: typeahead is case-insensitive via `LOWER(...) like "%q%"` built by string
  concatenation (`:1179`, `:1217`) — injectable and unindexable; the "See all" row is placed at
  index 4, so a zero-result search serialises as a JSON object, not an array; the infinite-scroll
  trigger condition is always true
  (`scrollTop() >= (height-height)*0.7` — `timeline.blade.php:151`, `search.blade.php:33`), so
  it fires on every scroll event.

### 3.7 Asking a question

1. `/discuss` (`routes.php:42` → `ForumController.php:53`) renders the list plus a left rail
   with categories, tags and "related questions" (`forum/forum-left-side.blade.php`).
2. "Start Discussion" (`forum-left-side.blade.php:6`) → `/startdiscussion` (auth,
   `routes.php:54`) → title, single category, multi-select tags, CKEditor body.
3. `storeDiscussion` (`ForumController.php:227-250`) implodes `tags[]` into a CSV, slugifies
   the title, stores `category` as one id, `view = 0`, then `redirect()->back()`.
4. Thread `/discuss/{slug}` (`:48` → `:87-96`) loads question, all answers (no pagination) and
   all comments, and increments the view counter (`ForumDiscussion.php:49-59`).
5. Logged-in users add answers (`/discuss/answer`) and comments (`/discuss/comment`).

Where it breaks / is stubbed:

- **Bad slug = 500**, not 404: `getpost1` calls `$data->id` without a null check
  (`ForumDiscussion.php:54`); the same pattern exists in `viewByTag`/`viewByCategory`
  (`ForumController.php:71-72, 80-81`).
- **No ownership checks** on edit/delete of a discussion or an answer — any authenticated user
  can `POST /discuss/update/` with someone else's `id` or hit `/discuss/delete/{id}`
  (`ForumController.php:124-156, 176-202`).
- **Stored XSS**: the question body and answer bodies are rendered with `{!! !!}`
  (`forum/discussion-details.blade.php:39,99,130`; `forum/index.blade.php:62`) and are saved
  from CKEditor without sanitisation.
- `discussUpdate` reports success even when validation fails (`:143`); `AnswerEdit` likewise
  (`:191`).
- `getDataSearch` uses `orWhere` as the only clause — harmless today, a footgun the moment
  another condition is added (`ForumDiscussion.php:33-39`).
- No pagination on answers/comments; no notification to the asker when answered.

### 3.8 Messaging

1. "Message" on a profile/product (`userDetail.blade.php:81`, `productDetailView.blade.php:136`)
   calls `jqcc.cometchat.chatWith(<u_id>)` (JS at `userDetail.blade.php:425-427`).
2. `jqcc` is loaded by CometChat's own `cometchatjs.php` on every page
   (`layouts/head.blade.php:9`, `layouts/footer.blade.php:207-208`). CometChat is a separate
   PHP application in `public/cometchat/` (v6.6.8, own config/integration/auth) that shares the
   site session; Laravel itself has zero chat code.
3. There is a second, newer attempt: `/user/chat/{u_id}` (`routes.php:30`) returns
   `resources/views/chat/index.blade.php`, a prebuilt React SPA whose bundle is hard-wired to
   `ec2-52-77-15-11.ap-southeast-1.compute.amazonaws.com:3000`. That instance belonged to an
   abandoned AWS migration, so the page loads and then cannot talk to anything.
4. The DB carries three unfinished chat schemas: `ishto_chat` (`sender`, `reciever` [sic],
   `message varchar(45)`), `tbl_chat_data` (per-user JSON blobs `chat_jsn`, `chatlst_jsn`,
   `grplst_jsn`) and CometChat's own `cometchat_*` tables.

Conclusion: messaging is **two abandoned integrations**, not one working feature. Any rebuild
has to decide whether chat is in scope, because nothing in this repo implements it.

### 3.9 Following and the timeline

Follow is a single AJAX call (`global.js:1434-1531`) to
`/followUnfollowPeople/{type}/{toId}/{fromId}` with **both ids and the verb supplied by the
browser** (`HomeController.php:1067-1095`). The endpoint is outside the `auth` group, so an
anonymous POST can create or delete any follow edge. The timeline then unions three
denormalised `SELECT`s into one derived table and pages through it with `skip/take`
(`HomeController.php:101-127`), which works but cannot be indexed well and re-runs the union
for every page.

---

## 4. Data model

Schema facts below are from the live dump (`data/mysql_backup/ishto.sql.gz`, 206 tables) plus
the Eloquent models. There are **no foreign keys anywhere** and several tables are MyISAM
(`users`, `tbl_item`, `tbl_follower`, `tbl_review`, `tbl_category`), so nothing enforces
referential integrity.

### 4.1 Core tables and columns

| Table | Model | Key columns (as used by the code) |
|---|---|---|
| `users` | `User.php` | `u_id` PK, `u_uniqid`, `u_name` (public slug), `u_firstnm`, `u_lastnm`, `u_email` (nullable, not unique in DB), `u_wrkemail`, `u_pass` (MD5), `u_phone`, `u_country` → `countries.ctr_id`, `u_image`, `cover_img`, `u_addr/u_city/u_state/u_zip`, `u_status`, `created_at/updated_at`, `fb_id`/`t_id`/`l_id`/`g_id`, plus unused `u_mcode`, `u_mvcode`, `u_verify`, `u_fb`, `platform`, `bedge`, `device_id`, `adi_num_invites` |
| `tbl_companydet` | `UserCompany.php` | `c_id` PK, `u_id` (not unique), `c_name`, `c_address`, `c_city`, `c_zip`, `c_state`, `c_country`, `c_phone`, `c_fax`, `mail`, `web`, `about` (varchar 255), `img`, `c_regyr`, `c_noemp`, and a column literally named `int` |
| `tbl_item` | `Product.php` | `i_id` PK, `i_userid` → `users.u_id`, `i_catid` → `tbl_category.c_id`, `i_subct` → `tbl_subcat.i_id`, `i_name`, `i_desc`, `popularity`, `img1..img8` (1-5 NOT NULL), `i_crdate` + `created_at`, `updated_at`, `i_status` |
| `tbl_item_images` | none | `Id`, `img` only — no product id, unreferenced by code |
| `tbl_category` | `Category.php` | `c_id`, `cntry_id`, `c_name`, `c_img`, `c_status` |
| `tbl_category_country` | none | `Id`, `ctr_id`, `cat_id` (the join actually used instead of `cntry_id`) |
| `tbl_subcat` | `SubCategory.php` | `i_id`, `i_catid`, `i_subctname`, `i_image`, `gimg`, `i_crdate`, `i_status` |
| `countries` | `Country.php` | `ctr_id`, `ctr_name`, `ctr_pid` (dial prefix) |
| `tbl_follower` | `Follower.php` | `f_id`, `frm_uid`, `to_uid`, `cdate` |
| `tbl_review` | `Review.php` | `re_id`, `re_from`, `re_to`, `re_text`, `re_quality`, `re_quanity`, `re_resp`, `re_avg`, `re_date`, `re_status` |
| `forum_discussion` | `ForumDiscussion.php` | `id`, `user_id`, `slug`, `title`, `category` (single id as varchar), `tags` (CSV of ids), `description` (raw HTML), `view`, timestamps |
| `discuss_answer` | `Discuss_answer.php` | `id`, `user_id`, `post_id` → `forum_discussion.id`, `text` (raw HTML), timestamps |
| `comments` | `Comment.php` | `id`, `user_id`, `post_id`, `step_id` (always 0), `text` (escaped), timestamps |
| `forum_categories`, `forum_tags` | `ForumCategory.php`, `ForumTag.php` | `id`, `slug`, `name` |
| `email_templates` | `EmailTemplate.php` | `type`, `value` (subject/body pairs) |
| `contact_us` | `ContactUs.php` | `name`, `email`, `phone`, `subject`, `message` |
| `ishto_chat` | none | `sender`, `reciever`, `message varchar(45)`, `c_date`, `type` |
| `tbl_chat_data` | none | `Userid`, `chat_jsn`, `chatlst_jsn`, `grplst_jsn` (TEXT JSON blobs) |
| `admin` | none | `username`, `password`, `email`, `status` (separate from `users`) |

### 4.2 Relationships as the code actually uses them

```
users 1 ─── n tbl_item            (tbl_item.i_userid)
users 1 ─── 0..1 tbl_companydet   (tbl_companydet.u_id)   ← upserted, never read
users n ─── n users               (tbl_follower.frm_uid / to_uid, self-join many-to-many)
users 1 ─── n tbl_review (as re_from)  and  n tbl_review (as re_to)  ← no product reference
tbl_category 1 ─── n tbl_subcat   (tbl_subcat.i_catid)
tbl_category n ─── n countries    (tbl_category_country, plus an unused tbl_category.cntry_id)
forum_discussion 1 ─── n discuss_answer (post_id)
forum_discussion 1 ─── n comments      (post_id)
forum_discussion n ─── n forum_tags    (CSV of ids in .tags) and n forum_categories (single id in .category)
```

Eloquent relations exist only for `User::country/followers/following`
(`User.php:35-45`), `Category::subCategory/products` (`Category.php:19-25`) and
`SubCategory::products` (`SubCategory.php:19-21`). **Product, Review, Follower, Company,
Discussion, Answer and Comment have no relations at all** — every join in the app is written by
hand with `DB::raw` / query builder in the controllers.

### 4.3 Oddities worth knowing before rebuilding

- **Reviews are person-to-person, not product-based.** `tbl_review` has no `i_id`; the "Product
  Quality" stars are about the seller's goods in general. A product page never shows that
  product's reviews.
- **Product images are denormalised into `img1..img8`** on `tbl_item` while a separate
  `tbl_item_images` table exists with no product key and no code using it. Two dead-end designs
  for the same concept.
- **`tbl_companydet` is write-only.** There is no read path in any view (confirmed by grep:
  `c_name`, `about`, `c_address` appear only in the edit form). It also permits many rows per
  user but the controller updates "the" row and only inserts when none exists
  (`HomeController.php:989-994`).
- **Category-country is modelled twice**: `tbl_category.cntry_id` (unused by the app) and the
  `tbl_category_country` join table (used).
- **Timestamps are inconsistent with the models.** `Product` declares
  `CREATED_AT = 'i_crdate'` but leaves `UPDATED_AT = 'updated_at'`, and the table has both
  `i_crdate` and `created_at` (`Product.php:10`; schema). `Product` inserts therefore write
  `i_crdate` and `updated_at` and leave `created_at` NULL on new rows (visible in the dump).
  `Follower` has `$timestamps` left on but the table has no `created_at`/`updated_at`, and its
  `$fillable` names `create` while the column is `cdate` (`Follower.php:10-11`).
- **Denormalised average:** `re_avg` is computed in PHP at insert time (`HomeController.php:1144-1146`)
  and never recalculated if a rating changes (there is no edit anyway).
- **JSON blobs for chat state** in `tbl_chat_data` (whole conversation list per user) — an
  approach that cannot be queried or paginated server-side.
- **No unique constraints on the things the app treats as unique:** follower pairs, reviews per
  pair, `forum_discussion.slug`, `users.u_email`. Uniqueness is enforced only by PHP
  `exists()` checks, which race.
- **Wide `users` row with mobile-app leftovers** (`device_id`, `platform`, `bedge`,
  `pnoti_alrt`, `alrt`, `persnl_det`, `u_description`, `u_subject`, `u_link`) that the web app
  never reads or writes.
- `tbl_item.i_desc`, `forum_discussion.description`, `discuss_answer.text` all store raw HTML
  from CKEditor with no sanitiser.

---

## 5. Code quality

### 5.1 Structure and size

- **One god controller.** `app/Http/Controllers/HomeController.php` is 1,631 lines with 44
  methods covering home, catalogue, product pages, 5 user pages, chat, 3 edit forms, 3 update
  handlers, reviews, search, contact mail, invite, cron jobs and image regeneration
  (`HomeController.php:43-1629`). Forum and auth are separate; everything else is in Home.
- Controllers are the only layer. There is no service, repository, request-validation class,
  transformer, policy or event. `app/Http/Requests/Request.php` is the empty Laravel stub;
  `app/Jobs/Job.php` is unused; `app/Listeners/` is empty.
- `ForumDiscussion`, `Discuss_answer`, `Comment`, `ForumCategory` and `ForumTag` contain query
  and persistence helpers (`getData`, `getpost1`, `storeData`, `deleteAllAnswer`…) — a mix of
  model and repository concerns, e.g. `ForumDiscussion.php:49-97`.
- Methods are declared as ordinary controller actions but **return PHP arrays**
  (`HomeController.php:190, 685, 903, 946, 1003, 1094, 1162, 1203, 1288, 1516`). Laravel turns
  them into JSON responses, which happens to work because every caller is `$.ajax`, but there
  are no status codes, no `response()->json`, and the methods are impossible to reuse.
- Blade is used as a template language plus raw PHP: `<?php … ?>` blocks appear in templates
  for image URL resolution and loops (`index.blade.php:329-338`, `userDetail.blade.php:21-38`,
  `productDetailView.blade.php:1-9, 43-88`, `addProduct.blade.php:93-112`).
- Unused scaffolding is still present: `welcome.blade.php`, `cookies.blade.php`,
  `chat.blade.php`, `productScroll.blade.php`, `productCategoryScroll.blade.php`,
  `auth/login.blade.php` + `auth/register.blade.php` (broken), `layouts.app` (missing),
  `AdiInviterController` (2017 third-party), `app/Utils/flarum_client/*` (~600 lines of a
  Flarum API client for a forum that was never wired up), `app/Http/Utils/utils.php` and
  `app/Utils/utils.php` (byte-identical duplicates that only `return "hola"`).

### 5.2 Copy-paste

| Repeated thing | Count | Evidence |
|---|---|---|
| The same `users + tbl_companydet + countries` profile query | 10 copies | `HomeController.php:79-84, 205-210, 344-356, 397-402, 439-444, 471-476, 499-504, 696-700, 715-719, 734-738` |
| Avatar/thumbnail URL resolution block | 28 copies of the user-thumb check, 8 of the product-thumb check | `grep -c "file_exists('upload/user_thumb/thumb_'" resources/views` |
| AdSense block (same client + slot) | 10 views | `grep -l pagead2.googlesyndication resources/views` |
| Follow button markup | in 8 views | `index.blade.php:345-356`, `userDetail.blade.php:56-77`, `userFollowers.blade.php`, `userFollowing.blade.php`, `userProducts.blade.php`, `userReviews.blade.php`, `searchScroll.blade.php:70-87`, `forum/index.blade.php:87-110` |
| HybridAuth provider config | 4 near-identical blocks + a 5th in `logout` | `AuthController.php:87-96, 149-158, 203-212, 254-264, 498-523` |
| `getUserUniqueId()` | 2 identical copies | `AuthController.php:370-376`, `CommonController.php:86-92` |
| Duplicate DOM ids on every page | `#loginForm`, `#email`, `#password`, `#search`, `#country` appear twice (header + popup, or header + hero) | `layouts/default.blade.php:73-108`, `layouts/header.blade.php:7-11, 49-63`, `index.blade.php:56-63, 118-135` |
| `forum/editDiscussion.blade.php` vs `start-discussion.blade.php` | same page copy-pasted; edit version still titled "Create Discussion" | `forum/editDiscussion.blade.php:17` |

### 5.3 Dead routes, methods and code

- Routes with no consumer or no purpose: `/test` (`routes.php:17`), `/productThumb`,
  `/userThumb` (`:146-147`, manual maintenance), `/introEmail` and `/increasePopularity`
  (`:162,164`, both public "cron" endpoints), `/user/chat/{u_id}` (`:30`, dead SPA),
  `find-friends/*` (`:167-169`, third-party), `Route::auth()` (`:14`, superseded).
- Dead methods: `AuthController::validator()`/`create()` (`:55-75`), `CommonController`
  duplicates, `CategoryTrait::getCategory()` used only by the footer, `utils::callFlarumForumClient`.
- Dead front-end: `.edit_profile` and `.edit_business` handlers (`global.js:1248-1294`) have no
  matching markup; OTP handlers (`global.js:935-975`) have no visible inputs; `.add-product-modal`
  (`global.js:1611-1621`) has no trigger. `productDetail.blade.php` duplicates
  `productDetailView.blade.php` markup.
- Commented-out blocks left in production code: `//$this->middleware('auth')` in four
  constructors (`HomeController.php:34`, `CommonController.php:20`, `DropDownController.php:23`,
  `ForumController.php:28`), the old Facebook SDK (`layouts/default.blade.php:13-21`), the
  Exhibition/Chat nav items (`layouts/header.blade.php:30-33`), OTP UI, cover-image upload,
  and the `socialSignupUserData` session flashes. 42 comment-only lines in `HomeController`
  alone.
- TODO/FIXME: none. The codebase carries no tracked debt markers at all.

### 5.4 Performance: N+1 and repeated queries

- **Every page loads all countries.** `AppServiceProvider.php:17-18` runs `Country::all()` and
  shares it with every view, including AJAX endpoints and image routes.
- **Every page loads the whole category tree with per-row counts.** The footer calls
  `CategoryTrait::getCategory()` (`layouts/footer.blade.php:48-49`), which does
  `with('subCategory')->get()->toArray()` (`CategoryTrait.php:10-19`). Both `Category` and
  `SubCategory` append `count_products` (`Category.php:15-29`, `SubCategory.php:15-25`), and each
  accessor runs `hasMany(...)->count()`. With the live data (130 categories, 1,755 subcategories)
  that is roughly **1,800 extra COUNT queries per rendered page**, and the `/products` page does it
  twice (controller at `HomeController.php:222-232` plus the footer).
- **User serialisation costs two queries per user.** `User` appends `count_followers` and
  `count_following` (`User.php:31-33, 47-53`), so every follower/following card on
  `userDetail.blade.php:238-395` fires 2 counts, plus a country query.
- **Unbounded eager load.** `productDetailView` loads `User::with('followers','following')`
  with no limit (`HomeController.php:324`); a seller with 3,000 followers serialises 3,000 users
  × 2 count queries.
- **Forum helpers are per-row queries.** `get_user_detail()` and `get_count_comments()` are
  called inside the list loop (`forum/index.blade.php:43,85; 72`), `get_forum_tags()` once per
  tag per post (`:76-79`), `get_count_category()` once per category in the sidebar
  (`forum-left-side.blade.php:16`).
- **`ORDER BY RAND()`** on the home page and "suggested products" (`HomeController.php:50,56,313`)
  sorts the whole product table on every request.
- **Repeated popularity writes on read paths**: every homepage render increments popularity for
  8 random products (`HomeController.php:60`), so browsing mutates data.
- **Missing pagination:** answers and comments load in full (`Discuss_answer.php:21-27`,
  `Comment.php:21-28`); "related questions" is `take(10)` (`ForumDiscussion.php:24-31`).
- **Timeline** re-runs a three-way `UNION` inside a derived table for each page and pages with
  `skip/take` (`HomeController.php:101-127`), with no total and no index-friendly ordering.
- **Image work in-request:** up to 3 Intervention resizes per photo synchronously inside
  `insertProduct` (`HomeController.php:642-672`), 8 photos per product.

### 5.5 Front-end quality

- One 1,638-line `public/assets/script/global.js` holds every page behaviour, keyed by DOM id
  (`#signUp`, `#signIn`, `#addProduct`, `#save_profile_edit`, `.follow_btn`, …), plus a
  hand-rolled modal factory (`public/assets/script/modal_config.js`) and a duplicate minified
  copy of both. Behaviour depends on which container the button sits in
  (`ele.parents('.sign-up')`, `ele.parents('.login_block')`, `global.js:605, 664`), so moving a
  button breaks it.
- Error/validation protocol is ad-hoc: `{result: 'success'|'validation_error'|'custom_validation_error'|'already_exist_error'|'userNotFound'|'invalid_no', message, data}`
  parsed by string comparison in ~15 handlers.
- Infinite scroll predicate is always true (`timeline.blade.php:151`, `search.blade.php:33`).
- Google Analytics, Tawk.to, AddThis, OneSignal, CometChat and a service worker are loaded from
  the shared layout on every page (`layouts/footer.blade.php:165-211`,
  `layouts/default.blade.php:406-414`); AdSense and reCAPTCHA are added per view
  (`index.blade.php:160,267-277,617`; `userDetail.blade.php:97-107`).

### 5.6 Security defects (all verified by reading)

| # | Severity | Issue | Evidence |
|---|---|---|---|
| 1 | Critical | **Unauthenticated file upload to the web root.** `/uploadFile` is public, accepts any extension, stores under `public/uploads/` with a `time_` prefix. PHP files there are executable. | `routes.php:134`; `CommonController.php:24-49` |
| 2 | Critical | **Unauthenticated arbitrary DB row delete/update and arbitrary file delete.** `/deleteUpload` trusts `table`, `idColumn`, `tableId`, `withTableRecord` from the request, e.g. `table=users&tableId=1&withTableRecord=delete`. | `routes.php:135`; `CommonController.php:51-84` (esp. 66-80) |
| 3 | Critical | **IDOR on profile, business and password updates.** `updatePassword($id)` changes *any* user's password with no check that `$id` is the caller; same for `updateProfile`/`updateBusiness`. | `HomeController.php:913-947, 752-904, 956-1004`; routes `:70-75` |
| 4 | High | **Follow edges can be forged by anyone.** Endpoint is outside `auth` and takes `fromId` from the URL. | `routes.php:138`; `HomeController.php:1067-1095` |
| 5 | High | **MD5 password hashing, no salt, no rehash.** | `AuthController.php:332, 397, 478`; `HomeController.php:933` |
| 6 | High | **SQL injection** through the search term, which is concatenated into `whereRaw`: `LOWER(i_name) like "%…%"`. | `HomeController.php:1179, 1217, 1267, 1275-1277` |
| 7 | High | **Stored XSS** in Q&A: descriptions and answers saved from CKEditor and rendered with `{!! !!}`. | `forum/discussion-details.blade.php:39,99,130`; `forum/index.blade.php:62`; `ForumController.php:227-250, 204-219` |
| 8 | High | **No authorisation on Q&A writes**: any logged-in user can edit/delete any discussion or answer. | `ForumController.php:124-156, 176-202` |
| 9 | Medium | **Secrets committed**: `config/settings.php:7-25` hard-codes Facebook, Twitter, LinkedIn and Google client ids/secrets; `mail_config.php:8-11` hard-codes AWS SES SMTP credentials; `public/config.php` and `public/lib/database_config.php` hold DB passwords (kept out of git per `docs/INVENTORY.md`). | files as cited |
| 10 | Medium | **Debug surfaces**: `/test`, `public/phpinfo.php`, `public/info.php`, `public/test.php`, `public/isttest.php`; `APP_DEBUG=true` in production per `docs/ARCHITECTURE.md`. | `routes.php:17`; `public/` |
| 11 | Medium | **Mass-mailing endpoints are public**: `/introEmail` mails new users, `/increasePopularity` writes every product row, `/productThumb`/`/userThumb` rewrite images. | `routes.php:146-147, 162, 164` |
| 12 | Medium | **Verification codes are returned to the caller**, so "verified" means nothing. | `CommonController.php:113, 140` |
| 13 | Medium | **Open CORS** applied to every response by the CSRF middleware. | `VerifyCsrfToken.php:21-28` |
| 14 | Low | Password reset tokens never expire and are derived from a predictable `md5(email).time()`. | `AuthController.php:432` |
| 15 | Low | `AdiInviterController` `include`s vendor files from `getcwd()`; the vendor script is 2017-era and CSRF-exempt. | `AdiInviterController.php:12,30,47`; `VerifyCsrfToken.php:9-12` |

### 5.7 Error handling and consistency

- Validation rules live inline in 8 different methods with hand-written message arrays
  (`HomeController.php:165-176, 573-593, 765-785, 918-926, 961-971, 1017-1033, 1125-1140,
  1600-1610`; `AuthController.php:308-328, 382-392, 418-425, 463-472`; `CommonController.php:97-106, 124-133`).
- Message keys often do not match the field names (`'firstName.required'` for a field called
  `first_name`, `HomeController.php:774` vs `:766`), so some messages never fire.
- Several handlers report success on failure (`ForumController.php:143, 191`).
- Missing-record paths return `view('error404')` with HTTP 200
  (`HomeController.php:384, 427, 459, 487, 515`); forum lookups 500 instead.
- No transactions around multi-table writes (`discussDelete` deletes discussion, answers,
  comments in three statements, `ForumController.php:148-156`).
- `Follower::insert` bypasses the model because the model cannot insert (wrong column name /
  timestamps); `Product::create` writes `i_crdate` + `updated_at` but not `created_at`.
- Inconsistent naming: `tbl_` prefixes on some tables, `Discuss_answer` (class) vs
  `discuss_answer` (table), `re_quanity` (typo in schema), `reciever` (typo in `ishto_chat`),
  `verfiyEmail` (typo in route), `u_firstnm`/`u_lastnm`, `$productDetail['re_from_u_name']`.

### 5.8 Tests, tooling, dependencies

- **No tests.** `tests/ExampleTest.php:17-20` asserts the home page contains "Laravel 5" — it
  would fail. `phpunit.xml` is the stock file; there are no feature or unit tests for any
  journey above.
- **No schema in version control.** `database/migrations/` has only Laravel's stock
  `users`/`password_resets` migrations (`2014_10_12_000000_create_users_table.php:17-24`),
  which describe an `id/name/email/password` table that does not exist. The real 206-table
  schema lives only in the dumps.
- **Abandoned build chain.** `package.json` + `gulpfile.js` compile
  `resources/assets/sass/app.scss` into a CSS file the site does not use; the served CSS is
  hand-maintained in `public/assets/style/stylesheet.css`. There is no asset versioning.
- **EOL stack:** Laravel 5.2 (2016), PHP 5.6 (EOL 2018), HybridAuth 2.6, CometChat 6.6.8,
  AdiInviter Pro 2017, jQuery 2.1.3, Bootstrap 3, CKEditor 4.6 from a plain `http://` CDN
  (`forum/discussion-details.blade.php:301`).
- `composer.json` mixes the framework with `hybridauth`, `aloha/twilio`, `intervention/image`,
  `phpmailer/phpmailer` — but PHPMailer is only used by the orphan `mail_config.php`, not by
  Laravel's mailer.

---

## 6. Candid assessment of the application

### What is good

1. **The domain model fits the business.** Users own companies and products, can follow each
   other, review each other and discuss in threads; the schema encodes exactly that, with a
   sensible separation of person/company/product/review/thread. Evidence: `tbl_companydet`
   (`UserCompany.php:14-16`), `tbl_item` (`Product.php:9-12`), `tbl_follower`, `tbl_review`,
   `forum_discussion` + `discuss_answer` + `comments`.
2. **Small, readable route surface.** 83 `Route::` statements, one file, named routes used
   consistently in views (`route('productDetailView', …)`), which makes the URL map easy to
   re-derive.
3. **Genuinely good SEO plumbing for a 2016 SMB site.** Per-page titles/descriptions, Open
   Graph, Twitter cards, Schema.org Organization JSON-LD, `sitemap.xml` + three sitemap parts,
   `manifest.json`, service worker, canonical host redirect (`index.blade.php:3-41`,
   `layouts/head.blade.php`, `.htaccess:1-9`).
4. **Useful UX decisions** that are rare in this class of app: combined product+people typeahead
   (`layouts/header.blade.php:114-215`), AJAX modals instead of full page loads
   (`modal_config.js`), infinite scroll on timeline and search, 3 generated thumbnail sizes per
   image (`HomeController.php:642-672`), EasyZoom on product photos
   (`productDetailView.blade.php:232-253`).
5. **Country-aware catalogue.** Categories are filtered by the seller's country via
   `tbl_category_country`, and the catalogue has a country selector that rewrites the URL
   (`HomeController.php:222-248`; `products.blade.php:270-301`). For a cross-border wholesale
   directory that is the right instinct.
6. **A real activity feed, not just a list of posts.** The three-way `UNION` over products,
   reviews and follows (`HomeController.php:101-127`) with a single chronological order is a
   clever, cheap way to build a timeline from a schema with no events table.
7. **Editable email copy without a deploy.** `email_templates(type, value)` + `welcomeEmail()`
   (`helpers.php:36-50`) lets marketing change the welcome/intro mail in the DB.
8. **The whole product is only ~2,800 lines of PHP.** Nothing here is architecturally
   irreplaceable; the features are simple enough that a rebuild can reuse the *data* and
   `docs/ARCHITECTURE.md` and start clean.

### What is bad

1. **It does not reliably work.** Three core journeys are broken as written: first-time
   social signup 500s after creating the account (`AuthController.php:130, 297`), adding a
   product cannot carry its images (`addProduct.blade.php:241,304-313` +
   `HomeController.php:622`), and the 3-day intro-email cron dies on a typo
   (`HomeController.php:1460`). Email/SMS verification is theatre
   (`CommonController.php:113,140`).
2. **Features exist as code but not as product.** Company profiles are write-only with an
   unreachable edit modal (`global.js:1248-1294`, no `.edit_profile` markup);
   email/phone verification UI is commented out; OneSignal is loaded but never called;
   `/user/chat/{u_id}` points at a dead EC2 host; the AdSense/Exhibition/Blog nav is
   commented out while the routes point to a separate WordPress.
3. **Security is not defensible.** Unauthenticated upload and delete endpoints
   (`CommonController.php:24-84`), IDOR on password change (`HomeController.php:913-947`),
   MD5 passwords, SQL injection in search, stored XSS in Q&A, no ownership checks on forum
   edits, and committed client secrets (`config/settings.php`). Any rebuild must treat the
   existing auth and upload surfaces as compromised-by-design, not as a starting point.
4. **It cannot scale past a few concurrent users.** The footer's category tree with per-row
   `count_products` appends issues ~1,800 COUNT queries on *every* page
   (`CategoryTrait.php:10-19` + `Category.php:15-29` + `SubCategory.php:15-25`), user
   serialisation adds 2 queries per person (`User.php:31-53`), and two hot pages use
   `ORDER BY RAND()`. The 2026 dump shows only ~1,360 products, so this was never stress-tested.
5. **One 1,631-line controller with ten copies of the same query.** See §5.2. The same six-line
   profile join is pasted ten times in `HomeController`; a schema change means ten edits.
6. **Data integrity is enforced nowhere.** No foreign keys, MyISAM tables, no unique indexes on
   follower pairs / reviews / slugs / emails, delete cascades done by hand
   (`ForumController.php:148-156`). Orphaned rows are inevitable; the dump already shows
   `tbl_item_images` with no product key and `tbl_chat_data` blobs nobody reads.
7. **Two of everything.** Two chat systems (CometChat + React SPA), two auth stacks
   (`Route::auth()` + custom), two forum generations (Laravel Q&A + phpBB tables), two
   category-country models, two product-image models, two `getUserUniqueId()`s, two copies of
   `utils.php`. This is the signature of a project assembled by successive contractors.
8. **No tests and no schema in git.** `tests/ExampleTest.php` asserts "Laravel 5"; migrations
   describe a table that does not exist. There is no way to reproduce a working environment
   from this repo without the production dump.
9. **Presentation is copy-pasted, not componentised.** 28 copies of the avatar-URL block, 10
   copies of the AdSense tag, duplicated DOM ids (`#loginForm`, `#email`, `#search`) on the same
   page, and a 1,638-line global JS file keyed on ids. Every visual change is a multi-file edit.
10. **EOL everything.** PHP 5.6, Laravel 5.2, HybridAuth 2.6, CKEditor over plain HTTP,
    jQuery 2.1.3. Even if the product were fine, it could not be hosted safely today.

### Defect register (the 15 things that decide the rebuild)

| # | Area | Defect | Evidence | Impact |
|---|---|---|---|---|
| 1 | Auth | Undefined `$input` in first-time FB/Google signup | `AuthController.php:130, 297` | 500 after account creation |
| 2 | Auth | `/register` renders a view extending a missing layout | `routes.php:14`; `auth/register.blade.php:1` | 500 |
| 3 | Auth | Verification codes returned in JSON, never checked | `CommonController.php:113, 140` | Fake verification |
| 4 | Products | Uploaded filenames never reach the form; PHP loop starts at 1 | `addProduct.blade.php:241, 304-313`; `HomeController.php:622` | Add-product likely impossible |
| 5 | Products | Suggested-product tiles all link to the current product | `productDetailView.blade.php:164, 174` | Wrong navigation |
| 6 | Profiles | Edit profile / edit business have no UI trigger; company never displayed | `global.js:1248-1294`; `userDetail.blade.php:110-120` | Dead features |
| 7 | Q&A | Unknown slug 500s | `ForumDiscussion.php:54`; `ForumController.php:71, 80` | 500 on any stale link |
| 8 | Q&A | No ownership checks on edit/delete | `ForumController.php:124-202` | Any user can vandalise content |
| 9 | Q&A | Raw HTML rendered unescaped | `forum/discussion-details.blade.php:39, 99` | Stored XSS |
| 10 | Security | Public upload + public arbitrary delete | `routes.php:134-135`; `CommonController.php:24-84` | RCE / data loss |
| 11 | Security | IDOR on `updatePassword`/`updateProfile`/`updateBusiness` | `HomeController.php:752-1004, 913-947` | Account takeover |
| 12 | Security | MD5 passwords; SQL injection in search | `AuthController.php:332`; `HomeController.php:1179` | Credential and data exposure |
| 13 | Perf | ~1,800 COUNT queries per page from category appends in the footer | `layouts/footer.blade.php:49`; `CategoryTrait.php:10-19` | Site cannot scale |
| 14 | Chat | Two abandoned chat stacks; no Laravel messaging | `routes.php:30`; `public/assets/chat/.../main.aa741e5e.js`; `ishto_chat` schema | Core promise missing |
| 15 | Ops | No tests, no migrations, EOL stack, committed secrets | `tests/ExampleTest.php:17`; `database/migrations/`; `config/settings.php:7-25` | Cannot rebuild or deploy safely from this repo alone |

### Bottom line for a rebuild decision

Keep: the **database** (it holds 10 years of real users, products and Q&A), the **URL scheme**
(`/products`, `/product/{id}`, `/user/{name}`, `/discuss/{slug}` — already SEO-indexed), and the
**content/SEO metadata** in the Blade heads. Treat the PHP application as a specification, not
as a foundation: every feature above is small enough to re-implement, and most of the hard work
(three auth providers, thumbnails, feed, Q&A, chat) is either broken or delegated to third-party
software that is itself EOL. If chat is in scope, it must be designed, not ported — there is no
working messaging implementation in this repo to port.

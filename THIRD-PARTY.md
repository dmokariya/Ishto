# Third-party code in this repository

The application code is MIT (see `LICENSE`). The following libraries are bundled,
unmodified, because the 2016 site loaded them from its own web root. Each keeps its own
licence; none of them are covered by Ishto's MIT grant.

## Front-end libraries (`public/assets/`)

| Library | Version | Licence |
|---|---|---|
| jQuery | 2.1.3 | MIT |
| jQuery UI | 1.11.x | MIT |
| Bootstrap | 3.x | MIT |
| Font Awesome | 4.4.0 | SIL Open Font License 1.1 (fonts), MIT (CSS) |
| Select2 | 3.x | MIT / Apache 2.0 |
| Handlebars | 2.x | MIT |
| Typeahead.js + Bloodhound | 0.10 | MIT |
| jQuery File Upload | 9.x | MIT |
| Lightbox2 | 2.x | MIT |
| iDangerous Swiper | 2.x | MIT (GPL for older releases) |
| Owl Carousel | 1.x | MIT |
| EasyZoom | 2.x | MIT |
| Isotope | 2.x | **GPLv3 or commercial** — see note below |
| WOW.js | 1.x | MIT |
| ResponsiveSlides.js | 1.x | MIT |
| jquery.ba-bbq | 1.2 | MIT / GPLv2 |
| jquery.countTo, jquery.viewportchecker, sorttable | various | MIT / GPLv2 |
| rating.js, SocialShare.js | — | as shipped in the theme bundle |

**Isotope** is dual-licensed (GPLv3 for open-source use, commercial otherwise). It is
included only because the original gallery used it. If you reuse this repository for
anything other than reading or a GPL-compatible project, replace Isotope or buy a licence.

## Server-side dependencies (`composer.json`, `vendor/`)

Laravel 5.2 and its Symfony components (MIT), Intervention Image (MIT), HybridAuth 2.6
(MIT/BSD), phpmailer 5.2 (LGPL 2.1), aloha/twilio (MIT), guzzle (MIT). The full resolved
set is pinned in `composer.lock`; run `composer licenses` for the authoritative list.

## The visual design

The layout, CSS and icon set derive from **NRGNetwork**, a ThemeForest template purchased
for this project in 2016. ThemeForest licences do not permit redistribution of the template
assets. They are present here as part of the archived application, not as a grant: if you
want to build on this design, buy a licence or replace the stylesheet.

## Not included

CometChat (commercial chat product), AdiInviter Pro, the phpBB/Flarum forum, the WordPress
blog, mPDF 5.3 and the ThemeForest template archive were part of the original hosting
account but are **not** in this repository — they are commercial or third-party products
that cannot be redistributed. The application runs without them; the chat, forum and blog
links simply point at files this repository does not ship.

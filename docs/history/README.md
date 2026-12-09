# Ishto, 2015–2019

A short history of the product this repository contains, written from the code, the
database, the Wayback Machine and the company's own records.

## Timeline

| When | What happened |
|---|---|
| **November 2014** | `ishtoapp.com` is registered at GoDaddy. The company, Ishto Technologies FZE, is set up in Dubai Silicon Oasis (DTEC). |
| **2015** | A marketing page goes live: *"a free global trade platform for wholesalers, importers and manufacturers"*, with an iPhone and Android app "available only on iOS and Android now — we are working hard to bring a web platform for you". |
| **2016** | The web platform ships and becomes the product: a social network where a trader gets a profile, a company record, a photo showcase of their goods, a follow graph, three-part trust reviews and a Q&A board. Built on Laravel 5.2 / PHP 5.6 with CometChat for messaging. |
| **2017–2018** | Catalogue and forum grow; the database moves to AWS RDS in Mumbai. Peak content: **924 products, ~4,100 company records, 104 discussion threads**. |
| **2019** | The company is acquired. Development stops; the site keeps serving, the Wayback Machine's last capture is **August 2019**. |
| **2026** | The source, database and uploads are recovered from the still-running host, documented, and published here. |

## The numbers (from the recovered database, 2026-12-09)

| | |
|---|---|
| Accounts | 12,321 |
| Accounts on disposable mail domains | 10,783 (87.5%) |
| Accounts that ever created a product | ~400 |
| Products | 924 |
| Company records | 4,118 (6,336 of 6,467 were later orphaned by a purge) |
| Q&A threads | 104 |
| Tables | 206, most of them inherited from CometChat, two forum installs, a WordPress blog and the Android app |

The honest reading: the directory had real content and a few hundred real sellers; the
"network" was mostly noise. A signup flow without working verification let 10,000+ bots in
between 2019 and 2021, which is why the user table looks the way it does.

## Where it was built

Dubai Silicon Oasis, DTEC. The team was small — the whole product is about 2,800 lines of
PHP across 15 models and 58 views, with a hand-written admin panel and a CometChat
installation bolted on the side.

## The public footprint, as archived

| Channel | What the archive shows |
|---|---|
| X / Twitter [@ishtoapp](https://web.archive.org/web/20160121205632/https://twitter.com/ishtoapp) | 316 tweets, 199 followers, 31 following in January 2016. Bio: *"Global B2B Trade Platform. New way of finding suppliers, buyers and producers… Dubai."* |
| Facebook [/ishtoapp](https://web.archive.org/web/20160126191356/https://www.facebook.com/ishtoapp) | Page existed from 2016; the 2019 capture is now behind Facebook's login wall |
| LinkedIn `company/ishto`, Instagram `@ishtoapp` | Accounts existed and were archived; both now require a login |
| YouTube `ishtoapp` | No channel; the handle 404s |

199 followers after a year of posting is the least flattering number in this repository, and
the most useful one: the audience never existed outside the trade shows.

## Archived copies

| Page | Capture |
|---|---|
| Landing page, 2015 | [web.archive.org](https://web.archive.org/web/20150803192212/http://www.ishtoapp.com/) |
| Home, 2016 | [web.archive.org](https://web.archive.org/web/20160109191642/http://www.ishtoapp.com/) |
| Products, 2018 | [web.archive.org](https://web.archive.org/web/20180329123436/https://www.ishtoapp.com/products) |
| Community guidelines, 2019 | [web.archive.org](https://web.archive.org/web/20190421221221/https://www.ishtoapp.com/community) |

## Why it is public now

The code was never open source while the company was trading. Five years after the
acquisition, with the site still running on a 2016 stack and nobody maintaining it, the
useful thing to do is let it be read: it is a complete, honest record of a small B2B social
network — what it got right, what it got wrong, and what the data looked like when it
stopped.

The buyer of the company is not named here. The acquisition itself is part of the record,
the commercial terms are not.

## What we would do differently

Three things, all visible in the code:

1. **Verification, from day one.** The signup flow returned the OTP in the HTTP response. The
   result was 10,000+ bot accounts and a graph with no signal.
2. **The catalogue before the network.** Sellers came for buyers, not for followers. The
   social features should have been earned by a working directory, not shipped alongside it.
3. **Authorisation.** The original code checked who you were in some places and not in
   others; by 2019 any visitor could change any account. That is not a bug you patch later.

The full technical review, including the security findings and the rebuild plan, is in
[`../REVIEW-APP.md`](../REVIEW-APP.md), [`../SECURITY-SUMMARY.md`](../SECURITY-SUMMARY.md) and
[`../REBUILD-PLAN.md`](../REBUILD-PLAN.md).

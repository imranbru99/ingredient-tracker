# Pebbleworks

Ingredient Tracker at Pebbleworks is how a Auckland kitchen opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Pebbleworks](docs/screenshots/dashboard.svg)

Ingredient Tracker is the restaurant desk Pebbleworks runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebbleworks
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0092`
- Three roles: owner, lead, and floor
- Sample rows that name Pebbleworks and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 192 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebbleworks uses Ingredient Tracker to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0092`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebbleworks only.

## Books

### Ingredient Tracker

Table `b0092_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Ingredient Tracker record 1 · Elena Novak Pebbleworks · Pebbleworks · 1788.00
- Ingredient Tracker record 2 · Jonas Vogel Pebbleworks · Pebbleworks · 1812.00
- Ingredient Tracker record 3 · Ines Novak Pebbleworks · Pebbleworks · 1836.00
- Ingredient Tracker record 4 · Hugo Vogel Pebbleworks · Pebbleworks · 1860.00

### Accounts · Ingredient Tracker

Table `b0092_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Due** (`due_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Ingredient Tracker party 1 · Greta Novak Pebbleworks · Pebbleworks · 1799.00
- Ingredient Tracker party 2 · Luca Vogel Pebbleworks · Pebbleworks · 1823.00
- Ingredient Tracker party 3 · Freya Novak Pebbleworks · Pebbleworks · 1847.00
- Ingredient Tracker party 4 · Mateo Vogel Pebbleworks · Pebbleworks · 1871.00

### Money · Pebbleworks

Table `b0092_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Ingredient Tracker cash 1 · Clara Novak Pebbleworks · Pebbleworks · 1810.00
- Ingredient Tracker cash 2 · Soren Vogel Pebbleworks · Pebbleworks · 1834.00
- Ingredient Tracker cash 3 · Petra Novak Pebbleworks · Pebbleworks · 1858.00
- Ingredient Tracker cash 4 · Nolan Vogel Pebbleworks · Pebbleworks · 1882.00

### Crew · Auckland

Table `b0092_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Ingredient Tracker crew 1 · Elena Novak Pebbleworks · Pebbleworks · 1821.00
- Ingredient Tracker crew 2 · Jonas Vogel Pebbleworks · Pebbleworks · 1845.00
- Ingredient Tracker crew 3 · Ines Novak Pebbleworks · Pebbleworks · 1869.00
- Ingredient Tracker crew 4 · Hugo Vogel Pebbleworks · Pebbleworks · 1893.00

### Suppliers · Ingredient Tracker

Table `b0092_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Ingredient Tracker supply 1 · Greta Novak Pebbleworks · Pebbleworks · 1832.00
- Ingredient Tracker supply 2 · Luca Vogel Pebbleworks · Pebbleworks · 1856.00
- Ingredient Tracker supply 3 · Freya Novak Pebbleworks · Pebbleworks · 1880.00
- Ingredient Tracker supply 4 · Mateo Vogel Pebbleworks · Pebbleworks · 1904.00

### Diary · Pebbleworks

Table `b0092_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Ingredient Tracker diary 1 · Clara Novak Pebbleworks · Pebbleworks · 1843.00
- Ingredient Tracker diary 2 · Soren Vogel Pebbleworks · Pebbleworks · 1867.00
- Ingredient Tracker diary 3 · Petra Novak Pebbleworks · Pebbleworks · 1891.00
- Ingredient Tracker diary 4 · Nolan Vogel Pebbleworks · Pebbleworks · 1915.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebbleworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Pebbleworks | manager@ingredient-tracker.test | password | Money, crew, and suppliers |
| Jonas Vogel Pebbleworks | staff@ingredient-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Ingredient Tracker**. The first sample already there is “Ingredient Tracker record 1 · Elena Novak Pebbleworks · Pebbleworks”.
3. The lead checks **Money · Pebbleworks** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Ingredient Tracker**.
5. The day closes with a line on **Diary · Pebbleworks**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebbleworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebbleworks uses it for the desk assistant: draft a reply, summarize **Diary · Pebbleworks**, or turn a restaurant note into a customer message in the language of New Zealand.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Pebbleworks uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `PEBB-0092`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Ingredient Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Ingredient Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebbleworks in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in NZD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for New Zealand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


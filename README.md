# Silverpoint

In Mumbai, Silverpoint runs All in One Business as the daily book of the desk, from the first quote to the paid invoice.

![Dashboard of Silverpoint](docs/screenshots/dashboard.svg)

All in One Business is the local business desk Silverpoint runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverpoint
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0922`
- Three roles: owner, lead, and floor
- Sample rows that name Silverpoint and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 1022 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverpoint uses All in One Business to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0922`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverpoint only.

## Books

### All in One Business

Table `b0922_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Location** (`location_name`, string)
- **Balance** (`balance_due`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- All in One Business record 1 · Amina Hossain Silverpoint · Silverpoint · 3158.00
- All in One Business record 2 · Yusuf Sultana Silverpoint · Silverpoint · 3182.00
- All in One Business record 3 · Noor Hossain Silverpoint · Silverpoint · 3206.00
- All in One Business record 4 · Farid Sultana Silverpoint · Silverpoint · 3230.00

### Accounts · All in One Business

Table `b0922_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- All in One Business party 1 · Hana Hossain Silverpoint · Silverpoint · 3169.00
- All in One Business party 2 · Imran Sultana Silverpoint · Silverpoint · 3193.00
- All in One Business party 3 · Sadia Hossain Silverpoint · Silverpoint · 3217.00
- All in One Business party 4 · Rahim Sultana Silverpoint · Silverpoint · 3241.00

### Money · Silverpoint

Table `b0922_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- All in One Business cash 1 · Lamia Hossain Silverpoint · Silverpoint · 3180.00
- All in One Business cash 2 · Kabir Sultana Silverpoint · Silverpoint · 3204.00
- All in One Business cash 3 · Nusrat Hossain Silverpoint · Silverpoint · 3228.00
- All in One Business cash 4 · Tariq Sultana Silverpoint · Silverpoint · 3252.00

### Crew · Mumbai

Table `b0922_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- All in One Business crew 1 · Amina Hossain Silverpoint · Silverpoint · 3191.00
- All in One Business crew 2 · Yusuf Sultana Silverpoint · Silverpoint · 3215.00
- All in One Business crew 3 · Noor Hossain Silverpoint · Silverpoint · 3239.00
- All in One Business crew 4 · Farid Sultana Silverpoint · Silverpoint · 3263.00

### Suppliers · All in One Business

Table `b0922_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- All in One Business supply 1 · Hana Hossain Silverpoint · Silverpoint · 3202.00
- All in One Business supply 2 · Imran Sultana Silverpoint · Silverpoint · 3226.00
- All in One Business supply 3 · Sadia Hossain Silverpoint · Silverpoint · 3250.00
- All in One Business supply 4 · Rahim Sultana Silverpoint · Silverpoint · 3274.00

### Diary · Silverpoint

Table `b0922_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- All in One Business diary 1 · Lamia Hossain Silverpoint · Silverpoint · 3213.00
- All in One Business diary 2 · Kabir Sultana Silverpoint · Silverpoint · 3237.00
- All in One Business diary 3 · Nusrat Hossain Silverpoint · Silverpoint · 3261.00
- All in One Business diary 4 · Tariq Sultana Silverpoint · Silverpoint · 3285.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverpoint Owner | admin@example.com | password | Every book, settings, and users |
| Amina Hossain Silverpoint | manager@all-in-one-business.test | password | Money, crew, and suppliers |
| Yusuf Sultana Silverpoint | staff@all-in-one-business.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **All in One Business**. The first sample already there is “All in One Business record 1 · Amina Hossain Silverpoint · Silverpoint”.
3. The lead checks **Money · Silverpoint** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · All in One Business**.
5. The day closes with a line on **Diary · Silverpoint**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverpoint uses it for the desk assistant: draft a reply, summarize **Diary · Silverpoint**, or turn a local business note into a customer message in the language of India.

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

Silverpoint uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `SILV-0922`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for All in One Business stay readable in the local script. A post, a knowledge article, or a record title from **All in One Business** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverpoint in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


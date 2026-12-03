# Swifthall

Swifthall keeps Storage Facility on one screen so a local business team in Dhaka can see jobs, stock, and cash together.

![Dashboard of Swifthall](docs/screenshots/dashboard.svg)

Storage Facility is the local business desk Swifthall runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swifthall
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0875`
- Three roles: owner, lead, and floor
- Sample rows that name Swifthall and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 975 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swifthall uses Storage Facility to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0875`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swifthall only.

## Books

### Storage Facility

Table `b0875_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Desk note** (`desk_note`, text)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Storage Facility record 1 · Amina Akter Swifthall · Swifthall · 2265.00
- Storage Facility record 2 · Yusuf Ali Swifthall · Swifthall · 2289.00
- Storage Facility record 3 · Noor Akter Swifthall · Swifthall · 2313.00
- Storage Facility record 4 · Farid Ali Swifthall · Swifthall · 2337.00

### Accounts · Storage Facility

Table `b0875_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Storage Facility party 1 · Hana Akter Swifthall · Swifthall · 2276.00
- Storage Facility party 2 · Imran Ali Swifthall · Swifthall · 2300.00
- Storage Facility party 3 · Sadia Akter Swifthall · Swifthall · 2324.00
- Storage Facility party 4 · Rahim Ali Swifthall · Swifthall · 2348.00

### Money · Swifthall

Table `b0875_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Storage Facility cash 1 · Lamia Akter Swifthall · Swifthall · 2287.00
- Storage Facility cash 2 · Kabir Ali Swifthall · Swifthall · 2311.00
- Storage Facility cash 3 · Nusrat Akter Swifthall · Swifthall · 2335.00
- Storage Facility cash 4 · Tariq Ali Swifthall · Swifthall · 2359.00

### Crew · Dhaka

Table `b0875_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Storage Facility crew 1 · Amina Akter Swifthall · Swifthall · 2298.00
- Storage Facility crew 2 · Yusuf Ali Swifthall · Swifthall · 2322.00
- Storage Facility crew 3 · Noor Akter Swifthall · Swifthall · 2346.00
- Storage Facility crew 4 · Farid Ali Swifthall · Swifthall · 2370.00

### Suppliers · Storage Facility

Table `b0875_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Storage Facility supply 1 · Hana Akter Swifthall · Swifthall · 2309.00
- Storage Facility supply 2 · Imran Ali Swifthall · Swifthall · 2333.00
- Storage Facility supply 3 · Sadia Akter Swifthall · Swifthall · 2357.00
- Storage Facility supply 4 · Rahim Ali Swifthall · Swifthall · 2381.00

### Diary · Swifthall

Table `b0875_diary`.

- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Storage Facility diary 1 · Lamia Akter Swifthall · Swifthall · 2320.00
- Storage Facility diary 2 · Kabir Ali Swifthall · Swifthall · 2344.00
- Storage Facility diary 3 · Nusrat Akter Swifthall · Swifthall · 2368.00
- Storage Facility diary 4 · Tariq Ali Swifthall · Swifthall · 2392.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swifthall Owner | admin@example.com | password | Every book, settings, and users |
| Amina Akter Swifthall | manager@storage-facility-ops.test | password | Money, crew, and suppliers |
| Yusuf Ali Swifthall | staff@storage-facility-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Storage Facility**. The first sample already there is “Storage Facility record 1 · Amina Akter Swifthall · Swifthall”.
3. The lead checks **Money · Swifthall** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Storage Facility**.
5. The day closes with a line on **Diary · Swifthall**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swifthall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swifthall uses it for the desk assistant: draft a reply, summarize **Diary · Swifthall**, or turn a local business note into a customer message in the language of Bangladesh.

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

Swifthall uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `SWIF-0875`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Storage Facility stay readable in the local script. A post, a knowledge article, or a record title from **Storage Facility** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swifthall in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


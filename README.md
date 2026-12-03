# Quarryline

Open Quarryline when the fleet in Johannesburg needs Equipment Maintenance Transport handled beside payroll, vendors, and the week's cash.

![Dashboard of Quarryline](docs/screenshots/dashboard.svg)

Equipment Maintenance Transport is the transport desk Quarryline runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarryline
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0493`
- Three roles: owner, lead, and floor
- Sample rows that name Quarryline and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 593 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarryline uses Equipment Maintenance Transport to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0493`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarryline only.

## Books

### Equipment Maintenance Transport

Table `b0493_record`.

- **Asset** (`asset_code`, string)
- **Fault** (`fault_title`, string)
- **Downtime hours** (`downtime_hr`, int)
- **Odometer** (`odometer_km`, int)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Equipment Maintenance Transport record 1 · Amara Diallo Quarryline · Quarryline · 4607.00
- Equipment Maintenance Transport record 2 · Chika Bello Quarryline · Quarryline · 4631.00
- Equipment Maintenance Transport record 3 · Kwame Diallo Quarryline · Quarryline · 4655.00
- Equipment Maintenance Transport record 4 · Amina Bello Quarryline · Quarryline · 4679.00

### Accounts · Equipment Maintenance Transport

Table `b0493_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)
- **Approved** (`approved_flag`, bool)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Equipment Maintenance Transport party 1 · Jelani Diallo Quarryline · Quarryline · 4618.00
- Equipment Maintenance Transport party 2 · Zuri Bello Quarryline · Quarryline · 4642.00
- Equipment Maintenance Transport party 3 · Kofi Diallo Quarryline · Quarryline · 4666.00
- Equipment Maintenance Transport party 4 · Ayo Bello Quarryline · Quarryline · 4690.00

### Money · Quarryline

Table `b0493_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Equipment Maintenance Transport cash 1 · Imani Diallo Quarryline · Quarryline · 4629.00
- Equipment Maintenance Transport cash 2 · Thabo Bello Quarryline · Quarryline · 4653.00
- Equipment Maintenance Transport cash 3 · Nia Diallo Quarryline · Quarryline · 4677.00
- Equipment Maintenance Transport cash 4 · Sefu Bello Quarryline · Quarryline · 4701.00

### Crew · Johannesburg

Table `b0493_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Equipment Maintenance Transport crew 1 · Amara Diallo Quarryline · Quarryline · 4640.00
- Equipment Maintenance Transport crew 2 · Chika Bello Quarryline · Quarryline · 4664.00
- Equipment Maintenance Transport crew 3 · Kwame Diallo Quarryline · Quarryline · 4688.00
- Equipment Maintenance Transport crew 4 · Amina Bello Quarryline · Quarryline · 4712.00

### Suppliers · Equipment Maintenance Transport

Table `b0493_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Equipment Maintenance Transport supply 1 · Jelani Diallo Quarryline · Quarryline · 4651.00
- Equipment Maintenance Transport supply 2 · Zuri Bello Quarryline · Quarryline · 4675.00
- Equipment Maintenance Transport supply 3 · Kofi Diallo Quarryline · Quarryline · 4699.00
- Equipment Maintenance Transport supply 4 · Ayo Bello Quarryline · Quarryline · 4723.00

### Diary · Quarryline

Table `b0493_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Equipment Maintenance Transport diary 1 · Imani Diallo Quarryline · Quarryline · 4662.00
- Equipment Maintenance Transport diary 2 · Thabo Bello Quarryline · Quarryline · 4686.00
- Equipment Maintenance Transport diary 3 · Nia Diallo Quarryline · Quarryline · 4710.00
- Equipment Maintenance Transport diary 4 · Sefu Bello Quarryline · Quarryline · 4734.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarryline Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Quarryline | manager@equipment-maintenance-transport.test | password | Money, crew, and suppliers |
| Chika Bello Quarryline | staff@equipment-maintenance-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Equipment Maintenance Transport**. The first sample already there is “Equipment Maintenance Transport record 1 · Amara Diallo Quarryline · Quarryline”.
3. The lead checks **Money · Quarryline** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Equipment Maintenance Transport**.
5. The day closes with a line on **Diary · Quarryline**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarryline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarryline uses it for the desk assistant: draft a reply, summarize **Diary · Quarryline**, or turn a transport note into a customer message in the language of South Africa.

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

Quarryline uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `QUAR-0493`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Equipment Maintenance Transport stay readable in the local script. A post, a knowledge article, or a record title from **Equipment Maintenance Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarryline in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


# Kindredlane

In Riyadh, Kindredlane runs Shelf Management as the daily book of the shop, from the first quote to the paid invoice.

![Dashboard of Kindredlane](docs/screenshots/dashboard.svg)

Shelf Management is the retail desk Kindredlane runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredlane
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0026`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredlane and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 126 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredlane uses Shelf Management to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0026`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredlane only.

## Books

### Shelf Management

Table `b0026_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Shelf price** (`shelf_price`, decimal)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Shelf Management record 1 · Omar Qureshi · Kindredlane · 534.00
- Shelf Management record 2 · Layla Haddad · Kindredlane · 558.00
- Shelf Management record 3 · Hassan Qureshi · Kindredlane · 582.00
- Shelf Management record 4 · Yara Haddad · Kindredlane · 606.00

### Accounts · Shelf Management

Table `b0026_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Shopper note** (`shopper_note`, text)
- **Contact** (`contact_name`, string)

Sample rows already loaded:

- Shelf Management party 1 · Karim Qureshi · Kindredlane · 545.00
- Shelf Management party 2 · Hiba Haddad · Kindredlane · 569.00
- Shelf Management party 3 · Samir Qureshi · Kindredlane · 593.00
- Shelf Management party 4 · Dina Haddad · Kindredlane · 617.00

### Money · Kindredlane

Table `b0026_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Shelf Management cash 1 · Rashid Qureshi · Kindredlane · 556.00
- Shelf Management cash 2 · Salma Haddad · Kindredlane · 580.00
- Shelf Management cash 3 · Farid Qureshi · Kindredlane · 604.00
- Shelf Management cash 4 · Amira Haddad · Kindredlane · 628.00

### Crew · Riyadh

Table `b0026_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Shelf Management crew 1 · Omar Qureshi Kindredlane · Kindredlane · 567.00
- Shelf Management crew 2 · Layla Haddad Kindredlane · Kindredlane · 591.00
- Shelf Management crew 3 · Hassan Qureshi Kindredlane · Kindredlane · 615.00
- Shelf Management crew 4 · Yara Haddad Kindredlane · Kindredlane · 639.00

### Suppliers · Shelf Management

Table `b0026_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Shelf Management supply 1 · Karim Qureshi Kindredlane · Kindredlane · 578.00
- Shelf Management supply 2 · Hiba Haddad Kindredlane · Kindredlane · 602.00
- Shelf Management supply 3 · Samir Qureshi Kindredlane · Kindredlane · 626.00
- Shelf Management supply 4 · Dina Haddad Kindredlane · Kindredlane · 650.00

### Diary · Kindredlane

Table `b0026_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)

Sample rows already loaded:

- Shelf Management diary 1 · Rashid Qureshi Kindredlane · Kindredlane · 589.00
- Shelf Management diary 2 · Salma Haddad Kindredlane · Kindredlane · 613.00
- Shelf Management diary 3 · Farid Qureshi Kindredlane · Kindredlane · 637.00
- Shelf Management diary 4 · Amira Haddad Kindredlane · Kindredlane · 661.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredlane Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Kindredlane | manager@shelf-management.test | password | Money, crew, and suppliers |
| Layla Haddad Kindredlane | staff@shelf-management.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Shelf Management**. The first sample already there is “Shelf Management record 1 · Omar Qureshi · Kindredlane”.
3. The lead checks **Money · Kindredlane** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Shelf Management**.
5. The day closes with a line on **Diary · Kindredlane**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredlane uses it for the desk assistant: draft a reply, summarize **Diary · Kindredlane**, or turn a retail note into a customer message in the language of Saudi Arabia.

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

Kindredlane uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `KIND-0026`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Shelf Management stay readable in the local script. A post, a knowledge article, or a record title from **Shelf Management** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredlane in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


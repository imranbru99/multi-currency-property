# Timbertable

Accra is where Timbertable put Multi Currency Property. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Timbertable](docs/screenshots/dashboard.svg)

Multi Currency Property is the real estate desk Timbertable runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Timbertable
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `TIMB-0446`
- Three roles: owner, lead, and floor
- Sample rows that name Timbertable and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 546 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Timbertable uses Multi Currency Property to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `TIMB-0446`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Timbertable only.

## Books

### Multi Currency Property

Table `b0446_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Property note** (`property_note`, text)
- **Asking price** (`asking_price`, decimal)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Multi Currency Property record 1 · Amara Mwangi Timbertable · Timbertable · 3714.00
- Multi Currency Property record 2 · Chika Okeke Timbertable · Timbertable · 3738.00
- Multi Currency Property record 3 · Kwame Mwangi Timbertable · Timbertable · 3762.00
- Multi Currency Property record 4 · Amina Okeke Timbertable · Timbertable · 3786.00

### Accounts · Multi Currency Property

Table `b0446_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Multi Currency Property party 1 · Jelani Mwangi Timbertable · Timbertable · 3725.00
- Multi Currency Property party 2 · Zuri Okeke Timbertable · Timbertable · 3749.00
- Multi Currency Property party 3 · Kofi Mwangi Timbertable · Timbertable · 3773.00
- Multi Currency Property party 4 · Ayo Okeke Timbertable · Timbertable · 3797.00

### Money · Timbertable

Table `b0446_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Multi Currency Property cash 1 · Imani Mwangi Timbertable · Timbertable · 3736.00
- Multi Currency Property cash 2 · Thabo Okeke Timbertable · Timbertable · 3760.00
- Multi Currency Property cash 3 · Nia Mwangi Timbertable · Timbertable · 3784.00
- Multi Currency Property cash 4 · Sefu Okeke Timbertable · Timbertable · 3808.00

### Crew · Accra

Table `b0446_crew`.

- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Multi Currency Property crew 1 · Amara Mwangi Timbertable · Timbertable · 3747.00
- Multi Currency Property crew 2 · Chika Okeke Timbertable · Timbertable · 3771.00
- Multi Currency Property crew 3 · Kwame Mwangi Timbertable · Timbertable · 3795.00
- Multi Currency Property crew 4 · Amina Okeke Timbertable · Timbertable · 3819.00

### Suppliers · Multi Currency Property

Table `b0446_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Multi Currency Property supply 1 · Jelani Mwangi Timbertable · Timbertable · 3758.00
- Multi Currency Property supply 2 · Zuri Okeke Timbertable · Timbertable · 3782.00
- Multi Currency Property supply 3 · Kofi Mwangi Timbertable · Timbertable · 3806.00
- Multi Currency Property supply 4 · Ayo Okeke Timbertable · Timbertable · 3830.00

### Diary · Timbertable

Table `b0446_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Multi Currency Property diary 1 · Imani Mwangi Timbertable · Timbertable · 3769.00
- Multi Currency Property diary 2 · Thabo Okeke Timbertable · Timbertable · 3793.00
- Multi Currency Property diary 3 · Nia Mwangi Timbertable · Timbertable · 3817.00
- Multi Currency Property diary 4 · Sefu Okeke Timbertable · Timbertable · 3841.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Timbertable Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Timbertable | manager@multi-currency-property.test | password | Money, crew, and suppliers |
| Chika Okeke Timbertable | staff@multi-currency-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Currency Property**. The first sample already there is “Multi Currency Property record 1 · Amara Mwangi Timbertable · Timbertable”.
3. The lead checks **Money · Timbertable** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Multi Currency Property**.
5. The day closes with a line on **Diary · Timbertable**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Timbertable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Timbertable uses it for the desk assistant: draft a reply, summarize **Diary · Timbertable**, or turn a real estate note into a customer message in the language of Ghana.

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

Timbertable uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `TIMB-0446`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Currency Property stay readable in the local script. A post, a knowledge article, or a record title from **Multi Currency Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Timbertable in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


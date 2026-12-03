# Crownfield

Crownfield's Professional Meeting Notes is the professional services record: a customer, a job, a price, and the person who did the work.

![Dashboard of Crownfield](docs/screenshots/dashboard.svg)

Professional Meeting Notes is the professional services desk Crownfield runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crownfield
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0679`
- Three roles: owner, lead, and floor
- Sample rows that name Crownfield and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 779 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crownfield uses Professional Meeting Notes to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0679`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crownfield only.

## Books

### Professional Meeting Notes

Table `b0679_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Professional Meeting Notes record 1 · Hana Wong Crownfield · Crownfield · 3341.00
- Professional Meeting Notes record 2 · Kenji Chen Crownfield · Crownfield · 3365.00
- Professional Meeting Notes record 3 · Mei Wong Crownfield · Crownfield · 3389.00
- Professional Meeting Notes record 4 · Sora Chen Crownfield · Crownfield · 3413.00

### Accounts · Professional Meeting Notes

Table `b0679_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Professional Meeting Notes party 1 · Minh Wong Crownfield · Crownfield · 3352.00
- Professional Meeting Notes party 2 · Aya Chen Crownfield · Crownfield · 3376.00
- Professional Meeting Notes party 3 · Wei Wong Crownfield · Crownfield · 3400.00
- Professional Meeting Notes party 4 · Haruto Chen Crownfield · Crownfield · 3424.00

### Money · Crownfield

Table `b0679_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional Meeting Notes cash 1 · Linh Wong Crownfield · Crownfield · 3363.00
- Professional Meeting Notes cash 2 · Jiwoo Chen Crownfield · Crownfield · 3387.00
- Professional Meeting Notes cash 3 · An Wong Crownfield · Crownfield · 3411.00
- Professional Meeting Notes cash 4 · Riku Chen Crownfield · Crownfield · 3435.00

### Crew · Osaka

Table `b0679_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional Meeting Notes crew 1 · Hana Wong Crownfield · Crownfield · 3374.00
- Professional Meeting Notes crew 2 · Kenji Chen Crownfield · Crownfield · 3398.00
- Professional Meeting Notes crew 3 · Mei Wong Crownfield · Crownfield · 3422.00
- Professional Meeting Notes crew 4 · Sora Chen Crownfield · Crownfield · 3446.00

### Suppliers · Professional Meeting Notes

Table `b0679_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Professional Meeting Notes supply 1 · Minh Wong Crownfield · Crownfield · 3385.00
- Professional Meeting Notes supply 2 · Aya Chen Crownfield · Crownfield · 3409.00
- Professional Meeting Notes supply 3 · Wei Wong Crownfield · Crownfield · 3433.00
- Professional Meeting Notes supply 4 · Haruto Chen Crownfield · Crownfield · 3457.00

### Diary · Crownfield

Table `b0679_diary`.

- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Professional Meeting Notes diary 1 · Linh Wong Crownfield · Crownfield · 3396.00
- Professional Meeting Notes diary 2 · Jiwoo Chen Crownfield · Crownfield · 3420.00
- Professional Meeting Notes diary 3 · An Wong Crownfield · Crownfield · 3444.00
- Professional Meeting Notes diary 4 · Riku Chen Crownfield · Crownfield · 3468.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crownfield Owner | admin@example.com | password | Every book, settings, and users |
| Hana Wong Crownfield | manager@professional-meeting-notes.test | password | Money, crew, and suppliers |
| Kenji Chen Crownfield | staff@professional-meeting-notes.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Meeting Notes**. The first sample already there is “Professional Meeting Notes record 1 · Hana Wong Crownfield · Crownfield”.
3. The lead checks **Money · Crownfield** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Professional Meeting Notes**.
5. The day closes with a line on **Diary · Crownfield**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crownfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crownfield uses it for the desk assistant: draft a reply, summarize **Diary · Crownfield**, or turn a professional services note into a customer message in the language of Japan.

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

Crownfield uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `CROW-0679`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Meeting Notes stay readable in the local script. A post, a knowledge article, or a record title from **Professional Meeting Notes** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crownfield in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


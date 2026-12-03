# Lanternmill

Hotel White Label at Lanternmill is how a Busan hotel opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Lanternmill](docs/screenshots/dashboard.svg)

Hotel White Label is the hospitality desk Lanternmill runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanternmill
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0588`
- Three roles: owner, lead, and floor
- Sample rows that name Lanternmill and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 688 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanternmill uses Hotel White Label to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0588`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanternmill only.

## Books

### Hotel White Label

Table `b0588_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Hotel White Label record 1 · Hana Kim Lanternmill · Lanternmill · 1612.00
- Hotel White Label record 2 · Kenji Park Lanternmill · Lanternmill · 1636.00
- Hotel White Label record 3 · Mei Kim Lanternmill · Lanternmill · 1660.00
- Hotel White Label record 4 · Sora Park Lanternmill · Lanternmill · 1684.00

### Accounts · Hotel White Label

Table `b0588_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Location** (`location_name`, string)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Hotel White Label party 1 · Minh Kim Lanternmill · Lanternmill · 1623.00
- Hotel White Label party 2 · Aya Park Lanternmill · Lanternmill · 1647.00
- Hotel White Label party 3 · Wei Kim Lanternmill · Lanternmill · 1671.00
- Hotel White Label party 4 · Haruto Park Lanternmill · Lanternmill · 1695.00

### Money · Lanternmill

Table `b0588_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Hotel White Label cash 1 · Linh Kim Lanternmill · Lanternmill · 1634.00
- Hotel White Label cash 2 · Jiwoo Park Lanternmill · Lanternmill · 1658.00
- Hotel White Label cash 3 · An Kim Lanternmill · Lanternmill · 1682.00
- Hotel White Label cash 4 · Riku Park Lanternmill · Lanternmill · 1706.00

### Crew · Busan

Table `b0588_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Hotel White Label crew 1 · Hana Kim Lanternmill · Lanternmill · 1645.00
- Hotel White Label crew 2 · Kenji Park Lanternmill · Lanternmill · 1669.00
- Hotel White Label crew 3 · Mei Kim Lanternmill · Lanternmill · 1693.00
- Hotel White Label crew 4 · Sora Park Lanternmill · Lanternmill · 1717.00

### Suppliers · Hotel White Label

Table `b0588_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Hotel White Label supply 1 · Minh Kim Lanternmill · Lanternmill · 1656.00
- Hotel White Label supply 2 · Aya Park Lanternmill · Lanternmill · 1680.00
- Hotel White Label supply 3 · Wei Kim Lanternmill · Lanternmill · 1704.00
- Hotel White Label supply 4 · Haruto Park Lanternmill · Lanternmill · 1728.00

### Diary · Lanternmill

Table `b0588_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Hotel White Label diary 1 · Linh Kim Lanternmill · Lanternmill · 1667.00
- Hotel White Label diary 2 · Jiwoo Park Lanternmill · Lanternmill · 1691.00
- Hotel White Label diary 3 · An Kim Lanternmill · Lanternmill · 1715.00
- Hotel White Label diary 4 · Riku Park Lanternmill · Lanternmill · 1739.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanternmill Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Lanternmill | manager@hotel-white-label.test | password | Money, crew, and suppliers |
| Kenji Park Lanternmill | staff@hotel-white-label.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel White Label**. The first sample already there is “Hotel White Label record 1 · Hana Kim Lanternmill · Lanternmill”.
3. The lead checks **Money · Lanternmill** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Hotel White Label**.
5. The day closes with a line on **Diary · Lanternmill**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanternmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanternmill uses it for the desk assistant: draft a reply, summarize **Diary · Lanternmill**, or turn a hospitality note into a customer message in the language of South Korea.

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

Lanternmill uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `LANT-0588`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel White Label stay readable in the local script. A post, a knowledge article, or a record title from **Hotel White Label** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanternmill in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


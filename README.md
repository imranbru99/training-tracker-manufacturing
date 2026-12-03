# Elmhouse

Open Elmhouse when the plant in Hanoi needs Training Tracker Manufacturing handled beside payroll, vendors, and the week's cash.

![Dashboard of Elmhouse](docs/screenshots/dashboard.svg)

Training Tracker Manufacturing is the manufacturing desk Elmhouse runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Elmhouse
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ELMH-0181`
- Three roles: owner, lead, and floor
- Sample rows that name Elmhouse and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 281 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Elmhouse uses Training Tracker Manufacturing to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ELMH-0181`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Elmhouse only.

## Books

### Training Tracker Manufacturing

Table `b0181_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Plant note** (`plant_note`, text)
- **Due** (`due_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Training Tracker Manufacturing record 1 · Hana Sato Elmhouse · Elmhouse · 3479.00
- Training Tracker Manufacturing record 2 · Kenji Suzuki Elmhouse · Elmhouse · 3503.00
- Training Tracker Manufacturing record 3 · Mei Sato Elmhouse · Elmhouse · 3527.00
- Training Tracker Manufacturing record 4 · Sora Suzuki Elmhouse · Elmhouse · 3551.00

### Accounts · Training Tracker Manufacturing

Table `b0181_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Training Tracker Manufacturing party 1 · Minh Sato Elmhouse · Elmhouse · 3490.00
- Training Tracker Manufacturing party 2 · Aya Suzuki Elmhouse · Elmhouse · 3514.00
- Training Tracker Manufacturing party 3 · Wei Sato Elmhouse · Elmhouse · 3538.00
- Training Tracker Manufacturing party 4 · Haruto Suzuki Elmhouse · Elmhouse · 3562.00

### Money · Elmhouse

Table `b0181_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Training Tracker Manufacturing cash 1 · Linh Sato Elmhouse · Elmhouse · 3501.00
- Training Tracker Manufacturing cash 2 · Jiwoo Suzuki Elmhouse · Elmhouse · 3525.00
- Training Tracker Manufacturing cash 3 · An Sato Elmhouse · Elmhouse · 3549.00
- Training Tracker Manufacturing cash 4 · Riku Suzuki Elmhouse · Elmhouse · 3573.00

### Crew · Hanoi

Table `b0181_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Training Tracker Manufacturing crew 1 · Hana Sato Elmhouse · Elmhouse · 3512.00
- Training Tracker Manufacturing crew 2 · Kenji Suzuki Elmhouse · Elmhouse · 3536.00
- Training Tracker Manufacturing crew 3 · Mei Sato Elmhouse · Elmhouse · 3560.00
- Training Tracker Manufacturing crew 4 · Sora Suzuki Elmhouse · Elmhouse · 3584.00

### Suppliers · Training Tracker Manufacturing

Table `b0181_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Training Tracker Manufacturing supply 1 · Minh Sato Elmhouse · Elmhouse · 3523.00
- Training Tracker Manufacturing supply 2 · Aya Suzuki Elmhouse · Elmhouse · 3547.00
- Training Tracker Manufacturing supply 3 · Wei Sato Elmhouse · Elmhouse · 3571.00
- Training Tracker Manufacturing supply 4 · Haruto Suzuki Elmhouse · Elmhouse · 3595.00

### Diary · Elmhouse

Table `b0181_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Training Tracker Manufacturing diary 1 · Linh Sato Elmhouse · Elmhouse · 3534.00
- Training Tracker Manufacturing diary 2 · Jiwoo Suzuki Elmhouse · Elmhouse · 3558.00
- Training Tracker Manufacturing diary 3 · An Sato Elmhouse · Elmhouse · 3582.00
- Training Tracker Manufacturing diary 4 · Riku Suzuki Elmhouse · Elmhouse · 3606.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Elmhouse Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Elmhouse | manager@training-tracker-manufacturing.test | password | Money, crew, and suppliers |
| Kenji Suzuki Elmhouse | staff@training-tracker-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Training Tracker Manufacturing**. The first sample already there is “Training Tracker Manufacturing record 1 · Hana Sato Elmhouse · Elmhouse”.
3. The lead checks **Money · Elmhouse** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Training Tracker Manufacturing**.
5. The day closes with a line on **Diary · Elmhouse**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Elmhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Elmhouse uses it for the desk assistant: draft a reply, summarize **Diary · Elmhouse**, or turn a manufacturing note into a customer message in the language of Vietnam.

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

Elmhouse uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `ELMH-0181`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Training Tracker Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Training Tracker Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Elmhouse in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in VND
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Vietnam and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


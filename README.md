# Go On Vacations — Laravel 12

Production-ready conversion of the static PHP travel website into a Laravel 12 application
with a **custom Bootstrap 5 admin panel** (no Filament / Backpack / Voyager).

Frontend design is unchanged — every hardcoded value now comes from the database.

---

## Stack

Laravel 12 · PHP 8.3+ · MySQL · Bootstrap 5 · jQuery · DataTables · CKEditor 5 ·
Spatie Laravel Permission · Razorpay

---

## Install

```bash
# 1. dependencies
composer install

# 2. environment
cp .env.example .env
php artisan key:generate
# edit .env → DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 3. theme assets  ← IMPORTANT
#    copy the "assets" folder from the old site into public/
#    result: public/assets/css, public/assets/js, public/assets/img, public/assets/fonts

# 4. database + real seed data
php artisan migrate --seed

# 5. storage symlink (for admin uploads)
php artisan storage:link

# 6. run
php artisan serve
```

### Logins

| Panel    | URL              | Email                        | Password        |
|----------|------------------|------------------------------|-----------------|
| Admin    | `/admin/login`   | `admin@goonvacations.in`     | `Admin@12345`   |
| Customer | `/login`         | `customer@goonvacations.in`  | `Customer@123`  |

Change both immediately on a live server.

---

## Seeded real data

Content was extracted directly from the original PHP pages, so the seeded site matches the old one:

- **12 packages** — Thailand, Bali, Singapore, Europe, Vietnam, Dubai, Maldives, North-East, South, Rajasthan, Kashmir, Goa — each with its real description, highlights, inclusions/exclusions, day-wise itinerary, FAQs and meta tags (plus demo hotels, departure dates and prices)
- **5 cruises** — Royal Caribbean, Celebrity, Genting Dream, Cordelia, Disney — with their real content blocks and CTA text
- **4 services** — Ticketing, Visa, Packages, Hotel Booking
- **Homepage** — 3 hero slides, 3 offer banners, 6 destination slider cards, 5 about cards, 5 activity cards, 3 testimonials
- **Navigation** — full header dropdowns + both footer columns, generated from the database
- **Settings** — logo, phone, email, WhatsApp, address, SMTP, SEO, Razorpay placeholders
- **Pages** — About (converted from `about.php`), Privacy Policy, Terms

---

## Routes

| Old file | New route |
|---|---|
| `index.php` | `/` |
| `thailand.php` … `goa.php` | `/packages/{slug}` |
| `royal-caribbean-cruise.php` … | `/cruises/{slug}` |
| `ticketing.php` / `visa.php` / `packages.php` / `hotel-booking.php` | `/services/{slug}` |
| `about.php` | `/about` (CMS page) |
| `contact-us.php` | `/contact-us` |

Add 301 redirects from the `.php` URLs in `.htaccess` if the old links are indexed.

---

## Admin modules

Dashboard · Package Categories · Destinations · Packages · Cruises · Services · Activities ·
Hero Slider · Offer Banners · About Cards · Testimonials · Navigation Menus ·
Bookings · Payments · Customers · Blogs · Pages · Contact Enquiries · Newsletter ·
Settings · Roles & Permissions · Admin Users

The **Packages** module is tabbed: Basic Info, Description, Itinerary, Inclusions,
Hotels & Dates, FAQs, Policies, SEO — with add/remove repeater rows for every list.

**Cruises** and **Services** share a "content blocks" editor (title + paragraph + bullet list),
which is exactly how those pages are laid out.

---

## Architecture notes

- **Two guards** — `web` for customers (`users` table), `admin` for staff (`admins` table). Spatie roles are bound to the `admin` guard.
- **`BaseCrudController`** — schema-driven CRUD. A module declares `$model`, `$routeName` and a `fields()` array; index, form, validation, image upload and delete are inherited. This is why there are 10 tiny controllers instead of 10 large ones.
- **`ContentEntityController`** — the same idea for Cruises and Services, which share a page layout.
- **`media()` helper** — resolves both legacy theme paths (`assets/img/...`) and admin uploads (`storage/...`), so existing images keep working while new uploads go to storage.
- **Menus** — `menus` table with `parent_id`, cached via `MenuService` and flushed automatically on save.
- **Settings** — key/value table, cached forever, invalidated on save. `setting('phone')` anywhere.
- **Bookings** — polymorphic (`bookable`) so packages and cruises share one booking flow. Booking code, invoice, payment receipt and status emails included.
- **Razorpay** — keys read from Settings first, then `.env`. Order creation + server-side signature verification in `RazorpayService`.

---

## Before going live

1. `APP_ENV=production`, `APP_DEBUG=false`, set `APP_URL`
2. Add Razorpay live keys under Admin → Settings → Payment
3. Add SMTP credentials under Admin → Settings → SMTP
4. `php artisan config:cache route:cache view:cache`
5. Point the web server document root at `public/`

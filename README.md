# Wedflow – Wedding Planner & Event Management

A PHP and MySQL web app for planning Indian weddings. Couples choose the wedding services they need (venue, decoration, photography, catering, makeup, mehndi and more), with their date, city, guest count and budget. The admin assigns an approved vendor and price to each item and tracks the platform commission. Vendors log in to accept or reject the work assigned to them.

> The code and database use the project's working name **WedEase** (`wedease_db`, `APP_NAME`). The name, logo and contact details that visitors see are set from the admin panel (see [Website name, logo and contact details](#website-name-logo-and-contact-details)).

![Home page – Classic Red theme](docs/preview.jpg)

## Features

**Couples (public site)**
- Wedding request form (`index.php`): pick features, set date, city, guests and budget range. The request gets a code and a shareable invoice (`invoice.php`) that can be printed or sent on WhatsApp.
- Book a single vendor service (`book.php`).
- New website design in `frontend/` with two traditional Indian themes, **Classic Red** and **Peacock Royale**: home, services, vendors, vendor details, wedding planner, about, contact, login/register and a couple dashboard (budget, guests, checklist, bookings, wishlist).

**Admin panel (`admin/`, AdminLTE 3)**
- Dashboard with totals, charts, recent bookings and vendors waiting for approval
- Customers, including each customer's requests: assign vendors, set prices, see commission profit
- Wedding requests, vendors (approve, reject, feature, commission %), service categories, wedding features, service listings, bookings
- Review moderation, contact messages, summary reports with a date filter
- **Website & Contact** settings: site name, tagline, logo, phone, email, address, map link and social media links

**Vendor panel (`vendor/`)**
- Log in with email or username, see the request items assigned to you, and accept or reject them.

## Tech stack

- PHP 8.0 or newer (tested on PHP 8.2), PDO
- MySQL 5.7+ or MariaDB 10.4+
- AdminLTE 3.2, Bootstrap 4, DataTables, Chart.js, Font Awesome (all included in `admin/assets/adminlte`)
- XAMPP for local development

## Getting started (XAMPP on Windows)

1. Install [XAMPP](https://www.apachefriends.org/) with PHP 8.0 or newer.
2. Clone the project into `htdocs`:
   ```bash
   git clone https://github.com/divyarajsinhgohil/wedding.git C:/xampp/htdocs/wedding
   ```
3. Start **Apache** and **MySQL** in the XAMPP Control Panel.
4. Open **http://localhost/wedding/install.php**. It creates the `wedease_db` database and all tables, the admin account, the 12 service categories, 12 wedding features and some demo data.
5. Sign in to the admin panel at **http://localhost/wedding/admin/**.

If you use a different folder name or a MySQL password, change `BASE_URL` and the `DB_*` values in `config/constants.php`.

> **phpMyAdmin import:** `database/wedease.sql` holds the main tables and categories only. If you import it, still open `install.php` once afterwards to add the remaining tables and the admin account.

## Demo logins

| Panel  | URL                                   | Username     | Password    |
|--------|---------------------------------------|--------------|-------------|
| Admin  | http://localhost/wedding/admin/        | `devanshiba` | `admin@123` |
| Vendor | http://localhost/wedding/vendor/login.php | `rajeshwari` | `demo@123`  |

Other demo vendors (`dreamscape`, `royalspice`, …) also use `demo@123`. Vendors added from the admin panel get `vendor@123` unless you set a password.

## Website name, logo and contact details

Go to **Admin → Settings → Website & Contact**. What you save there shows on the website straight away:

- **Top bar:** phone, email and social icons
- **Header and footer:** logo, name, tagline, address, phone, email and social icons
- **Contact page:** address, phone, working hours, email, WhatsApp and Google Maps link

Upload a PNG with a transparent background. If the logo already contains the name, untick **Show the website name next to the logo** to show the logo on its own, larger. Uploaded files are stored in `uploads/settings/`.

## Project structure

```
admin/            Admin panel (one folder per module, shared includes in admin/includes)
config/           constants.php (URLs, database), db.php, migrate.php, settings.php
database/         wedease.sql – base schema and categories
docs/             Screenshots for this README
frontend/         New public website design (Classic Red and Peacock Royale themes)
frontend_theme/   Earlier one-page "Royal Wedding" theme, kept for reference
uploads/          Uploaded files (site logo)
vendor/           Vendor login and dashboard
index.php         Wedding request form
book.php          Book a vendor service
invoice.php       Shareable invoice for a request
install.php       One-click database installer
```

## Current status

- The `frontend/` pages use sample data from `frontend/includes/data.php`. Only the site name, logo and contact details come from the database so far. The contact form, login and register pages there are not connected yet.
- The live request and booking forms are the root `index.php` and `book.php`.

## Before going live

- Change the admin password and set a MySQL password in `config/constants.php`.
- Delete or protect `install.php` after setup: every time it runs it resets the admin password to `admin@123`.
- Make sure the web server can write to `uploads/`.

# Tatad Boarding House — Management System

Laravel 12 + MySQL (XAMPP) version of the Figma prototype *Boarding House Management System*.

| Area | What it does |
|---|---|
| **Public website** | Home, interactive floor plan + room list (filter by floor and type), room details with gallery, online application form, application receipt, **track application** by reference + email, house rules |
| **Tenant portal** | Dashboard (balance, due date, announcements), rental info + **payment history**, messages/concerns with the owner (threads, unread badges), announcements, house rules, change password |
| **Owner portal** | Dashboard (occupancy, pending applications, outstanding balance, upcoming dues), rooms CRUD with photo upload + status (Available / Reserved / Unavailable with reason), applications review → **approve creates the tenant account automatically**, tenants (add walk-in tenant, edit, move-out, reset password, **record walk-in payments** with receipt numbers), concerns inbox, announcements (pin), house rules |

Rent balances need no cron job: each tenant is billed one month's rent per calendar month from move-in, minus recorded payments (see `app/Models/Tenancy.php`).

---

## Run it on XAMPP

Requirements: XAMPP with PHP 8.2+ (Apache + MySQL), Composer, Node.js 18+.

1. **Start MySQL** (and Apache) in the XAMPP Control Panel.
2. **Create the database.** Open <http://localhost/phpmyadmin> → *New* → name `tatad_bh`, collation `utf8mb4_unicode_ci` → *Create*.
3. **Configure `.env`** (copy `.env.example` to `.env` if it doesn't exist):
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tatad_bh
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Install and set up** (in this folder):
   ```bash
   composer install
   php artisan key:generate        # only if APP_KEY is empty
   php artisan migrate:fresh --seed  # creates tables + demo data
   npm install
   npm run build
   ```
5. **Run:**
   ```bash
   php artisan serve
   ```
   Open <http://127.0.0.1:8000>.

### Starting data and logins

`php artisan migrate:fresh --seed` gives a clean system: the 24 rooms from the floor plan (all empty and available), the house rules, and two accounts:

| Role | Login | Password |
|---|---|---|
| Owner / Admin | `owner@tatad.com` (at `/owner/login`) | `Tatad@2026` |
| Test tenant (in Room G01) | `tenant@tatad.com` **or** tenant ID `TBH-0001` | `tenant123` |

**Change the owner password** before real use (sidebar → *Change password*). Remove the test tenant when you go live: Owner → Tenants → Test Tenant → *End stay*.

### Useful commands

```bash
php artisan migrate:fresh --seed   # ERASES everything and goes back to the clean starting data
php artisan test                   # run the automated tests
npm run dev                        # live-reload CSS/JS while editing views
```

Contact details shown on the website are in `config/tatad.php` (or set `TATAD_PHONE`, `TATAD_EMAIL`, `TATAD_ADDRESS` in `.env`).

---

## Going online (PHP hosting, e.g. InfinityFree / Hostinger)

1. Run `npm run build` and `composer install --no-dev --optimize-autoloader` locally.
2. Export the database from phpMyAdmin (*Export → SQL*) and import it into the host's MySQL.
3. Upload the whole project. The web root must point to the `public/` folder.
   If the host doesn't allow that, upload the contents of `public/` to `htdocs/` and the rest one level up, then fix the two paths in `htdocs/index.php`.
4. On the server `.env`: set the host's `DB_*` values, `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://your-domain`.
5. Make `storage/` and `bootstrap/cache/` writable. Room photos are saved in `public/uploads/rooms` (no `storage:link` needed).

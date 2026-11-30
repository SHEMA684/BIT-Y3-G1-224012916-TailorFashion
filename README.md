# Online Women's Tailoring & Fashion
Demo video: (add link here)
**Student:** SHEMA THEIRRY · **Reg. No.:** 224012916 · **Group 1, project #91**
Customers (women) place custom-clothing orders; tailors are assigned and orders are tracked from *pending* to *delivered*.

Stack: vanilla PHP 8 (MVC-style, PDO prepared statements), MySQL, HTML5/CSS3, JavaScript (DOM + Fetch). No frameworks.

## Setup
1. Install XAMPP/WAMP (PHP 8.0+, MySQL). Start Apache + MySQL.
2. Import the database:
   ```
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
   (or import both files in phpMyAdmin, schema first)
3. Edit `config/db.php` if your MySQL user/password differ (default: `root`, empty password, DB `tailor_fashion`).
4. Run the built-in server from the project folder:
   ```
   php -S localhost:8000 -t public
   ```
   Open http://localhost:8000/index.php

## Demo accounts (seed.sql)
| Username | Password | Role |
|---|---|---|
| admin | password | admin (full CRUD + users + delete) |
| staff1 | password | staff (create/read/update) |

New users who register get the `staff` role. **Change the demo passwords before any real use.**

## Database (3NF)
`users`, `customers`, `tailors`, `orders` (orders.customer_id → customers, orders.tailor_id → tailors; ON DELETE RESTRICT). See `database/schema.sql`.

## Routes (`index.php?r=...`)
| Route | Purpose |
|---|---|
| `auth/login`, `auth/register`, `auth/logout` (POST) | Authentication |
| `dashboard` | Summary stats |
| `changelog` | Studio updates (login required) |
| `orders|customers|tailors|users` + `/index` `/create` `/store` `/edit&id=` `/update&id=` `/delete&id=` | Full CRUD for all 4 entities (`users` and delete are admin-only) |
| `api/orders&q=gown` (also `api/customers`, `api/tailors`, `api/users`) | **JSON API** used by live search (Fetch) |

## Security
`htmlspecialchars()` on all output (`e()` helper; JS uses `textContent`), CSRF token on every POST, server-side validation, `password_hash()`/`password_verify()`, PDO prepared statements, `session_regenerate_id()` on login, HttpOnly/SameSite cookies, role checks, whitelisted routes.

## Structure
```
config/db.php            PDO connection
app/bootstrap.php        session + autoload
app/helpers.php          e(), csrf, flash, auth helpers
app/resources.php        entity definitions (fields, validation, SQL)
app/controllers/         Auth, Dashboard, Resource (generic CRUD + JSON API)
app/views/               layout, auth, dashboard, changelog, resource list/form
public/                  index.php (front controller) + assets/
database/                schema.sql, seed.sql
docs/TEST_PLAN.md        test cases
```

## Test evidence
Run the cases in `docs/TEST_PLAN.md`, fill the Actual/Result columns and add screenshots in `docs/screenshots/`.

## XAMPP quick start (Windows)
1. Copy this folder to `C:\xampp\htdocs\tailorfashion\` (so `public`, `app`, `config` are inside it).
2. Start **Apache** and **MySQL** in XAMPP.
3. phpMyAdmin → Import `database/schema.sql`, then `database/seed.sql`.
4. Open `http://localhost/tailorfashion/` and log in with `admin` / `password`.

## Photos
- Orders accept garment / design-reference photos; customers, tailors, and users accept profile photos. Uploads support JPG, PNG, or WebP up to 2 MB, are type-checked server-side, stored under random names in `public/uploads/`, and removed when replaced or deleted.
- The dashboard lookbook and atelier banner use locally stored fashion photography in `public/assets/`.
- Existing database? If you already ran `database/add_photos.sql`, run `database/add_profile_photos.sql` once in phpMyAdmin. If you have not added any photos yet, run both migration files. A fresh `schema.sql` import already includes the photo columns.

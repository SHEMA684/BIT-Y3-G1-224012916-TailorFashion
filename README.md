# Online Women's Tailoring & Fashion

**Student:** SHEMA THEIRRY · **Reg. No.:** 224012916 · **Group 1, Project #91**
**Repository:** `BIT-Y3-G1-224012916-TailorFashion`
**Demo video:** (add link here)

Customers (women) place custom-clothing orders. Tailors are assigned to each order and the order is tracked from *pending* to *delivered*. Orders, customers, tailors and users can have photos.

Built with vanilla PHP 8 (MVC-style, PDO prepared statements), MySQL, HTML5/CSS3 and JavaScript (DOM + Fetch). No Laravel, React, Vue or Bootstrap is used.

---

## 1. Requirements

- PHP 8.0+ (8.1+ recommended)
- MySQL 5.7+ / MariaDB 10.4+
- XAMPP (or another PHP/MySQL local server)
- A web browser

---

## 2. Installation with XAMPP

1. Download or clone this repository.
2. Copy the `BIT-Y3-G1-224012916-TailorFashion` folder into `C:\xampp\htdocs\` (so `app`, `config` and `public` are directly inside it).
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open phpMyAdmin: `http://localhost/phpmyadmin`.
5. Click **Import**, choose `database/schema.sql` and import it. This creates the database `tailor_fashion` and its 4 tables.
6. Click **Import** again and import `database/seed.sql` (demo users, tailors, customers and orders).
7. Check `config/db.php`. The default XAMPP settings are:
   - Host: `127.0.0.1`
   - Database: `tailor_fashion`
   - Username: `root`
   - Password: empty (change these if your MySQL configuration is different)
8. Open `http://localhost/BIT-Y3-G1-224012916-TailorFashion/` (the root `index.php` redirects to `public/`).
9. Log in with a demo account below, or click **Register** to create a new account.

Alternative without Apache: run `php -S localhost:8000 -t public` inside the project folder and open `http://localhost:8000/index.php`.

---

## 3. Demo accounts (from seed.sql)

| Username | Email | Password | Role |
|---|---|---|---|
| `admin` | admin@tailorfashion.rw | `password` | admin |
| `staff1` | staff1@tailorfashion.rw | `password` | staff |

Login accepts the username or the email. New users who register get the `staff` role. These passwords are for demo only, so change them before any real use.

---

## 4. Main features

### Staff
- Register and log in securely (passwords are hashed).
- View the dashboard with order counts and revenue.
- Create, view and edit orders, customers and tailors.
- Search records with live search (no page reload).
- Upload garment, customer and tailor photos.

### Administrator
- Everything staff can do, plus:
- Delete orders, customers and tailors (deleting is blocked if the record is still in use).
- Manage users: add, edit roles, delete, and upload profile pictures.

### Business rules
- An order always belongs to one customer and one tailor.
- A customer or tailor that still has orders cannot be deleted.
- Order status values: `pending`, `in_progress`, `ready`, `delivered`, `cancelled`.

---

## 5. Project structure

```
BIT-Y3-G1-224012916-TailorFashion/
├── config/
│   └── db.php                  PDO database connection
├── app/
│   ├── bootstrap.php           session + includes
│   ├── helpers.php             e(), CSRF, flash messages, auth helpers
│   ├── resources.php           entity definitions (fields, validation, SQL)
│   ├── controllers/
│   │   ├── AuthController.php        login, register, logout
│   │   ├── DashboardController.php   summary statistics
│   │   └── ResourceController.php    generic CRUD + JSON API + photo upload
│   └── views/
│       ├── layout/             header.php, footer.php
│       ├── auth/               login.php, register.php
│       ├── dashboard/          index.php
│       ├── changelog/          index.php
│       └── resource/           list.php, form.php
├── database/
│   ├── schema.sql              tables, keys, constraints
│   ├── seed.sql                demo data
│   ├── add_photos.sql          migration for existing databases
│   └── add_profile_photos.sql  migration for existing databases
├── public/
│   ├── index.php               front controller (router)
│   ├── assets/                 style.css, app.js, images
│   └── uploads/                uploaded photos (git-ignored)
├── docs/
│   ├── TEST_PLAN.md            test cases and results
│   └── screenshots/            test evidence
├── index.php                   redirects to public/
└── README.md
```

---

## 6. Database design (3NF)

| Table | Primary key | Foreign keys | Main columns |
|---|---|---|---|
| `users` | `user_id` | none | username, email, password_hash, role, photo, created_at |
| `tailors` | `tailor_id` | none | full_name, phone, specialty, photo |
| `customers` | `customer_id` | none | full_name, phone, measurements, photo |
| `orders` | `order_id` | `customer_id` → customers, `tailor_id` → tailors | garment_type, amount, due_date, status, photo |

Both foreign keys use `ON DELETE RESTRICT`. See `database/schema.sql`.

---

## 7. Routes

All routes use `index.php?r=<route>`.

| Route | Purpose |
|---|---|
| `auth/login`, `auth/register` | Authentication pages |
| `auth/logout` (POST) | Log out |
| `dashboard` | Summary statistics |
| `changelog` | Studio updates (login required) |
| `orders`, `customers`, `tailors`, `users` + `/index` | Lists with live search |
| `<entity>/create` and `/store` | New record form and save |
| `<entity>/edit&id=` and `/update&id=` | Edit form and save |
| `<entity>/delete&id=` (POST) | Delete (admin only) |
| `api/<entity>&q=` | JSON API |

`users` is admin-only.

### JSON API (Fetch / live search)
```
GET index.php?r=api/orders&q=gown
```
Returns JSON with the matching rows. The same endpoint exists for `customers`, `tailors` and `users`. The page calls it with `fetch()` and updates the table without reloading.

---

## 8. Security

- Output escaped with `htmlspecialchars()` (`e()` helper); JavaScript uses `textContent`.
- CSRF token on every POST form.
- Server-side validation on every field (type, length, range, allowed values).
- Passwords stored with `password_hash()` and checked with `password_verify()`.
- PDO prepared statements for all queries.
- `session_regenerate_id()` on login; HttpOnly and SameSite cookies.
- Role checks on every page; whitelisted routes only.

---

## 9. Photo uploads

- Orders accept garment / design-reference photos. Customers, tailors and users accept profile photos.
- Allowed types: JPG, PNG or WebP, maximum 2 MB, checked on the server (`finfo` + `getimagesize`).
- Files are stored under random names in `public/uploads/`, and `.htaccess` there blocks script execution.
- Old files are deleted when a photo is replaced or the record is deleted.
- Existing database? Run `database/add_photos.sql`, then `database/add_profile_photos.sql` once in phpMyAdmin. A fresh `schema.sql` import already includes the photo columns.

---

## 10. Testing

The test cases (happy and failure paths) are in [`docs/TEST_PLAN.md`](docs/TEST_PLAN.md). Test evidence screenshots are in `docs/screenshots/`.

---

## 11. Submission

- GitHub repository: `BIT-Y3-G1-224012916-TailorFashion`
- Collaborator added: `bemmy2005`
- Demo video: (add link here)

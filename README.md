# Crystal Heaven — Interior Design App (PHP + MySQL)

A multi-page PHP version of the Crystal Heaven interior design app, designed
to run on **XAMPP** (Apache + MySQL + PHP 7.4+).

The frontend uses PHP to ensure robustness and efficiency.The
backend uses MySQL via PDO. Each visitor (logged-in or guest) gets their
**own favorites and cart**, scoped via a persistent cookie token.

---

## 1. Requirements

- [XAMPP](https://www.apachefriends.org/) with **PHP 7.4+** and **MySQL/MariaDB**
- A modern browser

---

## 2. Installation

### Step 1 — Copy the project

Copy the entire `crystal_heaven/` folder into your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\crystal_heaven\
```

(On macOS / Linux: `/Applications/XAMPP/htdocs/` or `/opt/lampp/htdocs/`)

### Step 2 — Start XAMPP

Open the XAMPP control panel and start **Apache** and **MySQL**.

### Step 3 — (Optional) Adjust DB credentials

Default XAMPP MySQL credentials are `root` / *(empty password)*.
If yours differ, edit `includes/config.php`:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'crystal_heaven');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Step 4 — Run the installer

Open **once** in your browser:

```
http://localhost/crystal_heaven/install.php
```

This will:
1. Create the `crystal_heaven` database
2. Create all tables
3. Seed designers, designs, products and demo bookings
4. Create the three demo accounts (password: `password123`)

> ⚠️ **Delete `install.php`** afterwards for safety.

#### Manual alternative (phpMyAdmin)

If you prefer, open phpMyAdmin → **Import** → choose `database/crystal_heaven.sql`.
Then create your users via the **Register** form on the site.

### Step 5 — Open the app

```
http://localhost/crystal_heaven/
```

---

## 3. Demo Accounts

| Role     | Email              | Password      |
|----------|--------------------|---------------|
| Admin    | admin@ch.pk        | password123   |
| Designer | designer@ch.pk     | password123   |
| Customer | customer@ch.pk     | password123   |

---

## 4. Pages

| File                 | URL                        | Description                                 |
|----------------------|----------------------------|---------------------------------------------|
| `index.php`          | `/`                        | Home (hero, featured designs/products)      |
| `explore.php`        | `/explore.php`             | Filterable design catalogue                 |
| `design.php?id=...`  | `/design.php?id=1`         | Design detail page                          |
| `shop.php`           | `/shop.php`                | Furniture & decor shop                      |
| `designers.php`      | `/designers.php`           | Designer listings                           |
| `booking.php?...`    | `/booking.php?designer_id=1` | Book a designer                          |
| `favorites.php`      | `/favorites.php`           | Saved designs / products (per visitor)      |
| `cart.php`           | `/cart.php`                | Shopping cart (per visitor)                 |
| `login.php`          | `/login.php`               | Sign in / Register (Customer or Designer)   |
| `logout.php`         | `/logout.php`              | Log out                                     |
| `profile.php`        | `/profile.php`             | User profile + bookings                     |
| `admin.php`          | `/admin.php`               | Admin panel (admin role only)               |
| `designer_dash.php`  | `/designer_dash.php`       | Designer dashboard (designer role only)     |
| `api/actions.php`    | `/api/actions.php`         | AJAX endpoint (cart / favorites toggle)     |

---

## 5. Folder Structure

```
crystal_heaven/
├── api/
│   └── actions.php         # AJAX endpoints (cart + favorites)
├── assets/
│   ├── css/style.css       # All styles (preserved from original)
│   └── js/app.js           # Frontend glue (toast, cart/fav AJAX)
├── database/
│   └── crystal_heaven.sql  # Schema + seed data
├── includes/
│   ├── config.php          # DB credentials
│   ├── db.php              # PDO connection
│   ├── auth.php            # Sessions, visitor token, helpers
│   ├── header.php          # Shared site header / nav
│   ├── footer.php          # Shared site footer
│   └── cards.php           # Card render helpers (design / product / designer)
├── index.php               # Pages (one per route)
├── explore.php
├── design.php
├── shop.php
├── designers.php
├── booking.php
├── favorites.php
├── cart.php
├── login.php
├── logout.php
├── profile.php
├── admin.php
├── designer_dash.php
├── install.php             # One-click installer (delete after use)
└── README.md
```

---

## 6. How "per-visitor" Favorites & Cart Work

- On first visit, a long-lived cookie `ch_visitor` is issued with a random token.
- All `favorites` and `cart_items` rows are stored against that token.
- When a user **logs in or registers**, their existing visitor cart and
  favorites are automatically linked to their `user_id` (the cookie token
  remains the canonical scope, so the same browser keeps the same items).
- Two different visitors / browsers therefore have **completely independent**
  favorites and carts.

---

## 7. Database Schema (high level)

- **users** — accounts (admin / designer / customer), bcrypt password hash
- **designers** — designer profiles (linked to users.designer_id)
- **designer_slots** — bookable time slots per designer
- **designs** — interior design catalogue
- **products** — shop products
- **favorites** — visitor/user → (design|product) mapping
- **cart_items** — visitor/user cart contents (with qty)
- **bookings** — designer bookings (date, slot, service, status, amount)

See `database/crystal_heaven.sql` for full DDL.

---

## 8. Troubleshooting

- **"Database connection failed"** → check `includes/config.php` matches your
  XAMPP MySQL credentials, and that MySQL is running in the XAMPP panel.
- **Blank page** → enable PHP error display: in `php.ini`, set
  `display_errors = On`, then restart Apache.
- **Login fails for demo accounts** → re-run `install.php` to reset the demo
  users, or register a fresh account from the **Register** tab.
- **Favorites / cart appear empty after login** → make sure cookies are
  enabled (the visitor token is stored in a cookie).

---

## 9. Security Notes

This is an educational/demo project. For production use you should:

- Delete `install.php`
- Set a non-empty MySQL password
- Add CSRF tokens to all POST forms
- Serve over HTTPS and set `Secure` cookies
- Validate / sanitize uploaded image URLs more strictly
- Add rate limiting on login

---

Enjoy! 🏛✨

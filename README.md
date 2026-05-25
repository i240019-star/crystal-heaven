# Crystal Heaven 🏛✨
### An Interior Design Marketplace — Built with PHP & MySQL

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-Ready-FB7A24?logo=apache&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

A full-stack web application where customers can explore interior designs, shop furniture, book designers, and manage their cart & favorites — all with a multi-role authentication system.

---

## 📸 Screenshots

### 🏠 Customer Pages
| Home | Explore Designs | Shop |
|------|----------------|------|
| ![Home](screenshots/home.png) | ![Explore](screenshots/explore.png) | ![Shop](screenshots/shop.png) |

| Favourites | Cart | Slot Booking |
|-----------|------|--------------|
| ![Favourites](screenshots/favourite.png) | ![Cart](screenshots/cart.png) | ![Booking](screenshots/slotBooking.png) |

### 🎨 Designer Pages
| Designer Dashboard | My Designs | Bookings Detail |
|-------------------|------------|-----------------|
| ![Designer Dashboard](screenshots/designerDashboard.png) | ![Designer Designs](screenshots/designerDesigns.png) | ![Designer Bookings](screenshots/designerBookingsDetail.png) |

### 🔧 Admin Pages
| Admin Dashboard | User Management | Product Management |
|----------------|-----------------|-------------------|
| ![Admin Dashboard](screenshots/adminDashboard.png) | ![User Manage](screenshots/adminUserManage.png) | ![Product Update](screenshots/adminProductUpdate.png) |

---

## ✨ Features

- **Multi-role authentication** — Admin, Designer, and Customer roles with bcrypt passwords
- **Guest support** — Cart & favorites work without login (cookie-scoped per visitor)
- **Designer booking system** — Book time slots with specific designers
- **AJAX cart & favorites** — Instant toggle without page reload
- **Admin panel** — Full control over users, designs, products, and bookings
- **Designer dashboard** — Designers manage their own listings and bookings
- **Responsive UI** — Works on all screen sizes

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 7.4+ |
| Database | MySQL / MariaDB (via PDO) |
| Frontend | HTML, CSS, Vanilla JavaScript |
| Server | Apache (XAMPP) |
| Auth | bcrypt password hashing |

---

## ⚙️ Installation & Setup

### Requirements
- [XAMPP](https://www.apachefriends.org/) with PHP 7.4+ and MySQL

### Step 1 — Clone the repository
```bash
git clone https://github.com/i240019-star/crystal-heaven.git
```
Move the `crystal-heaven/` folder into your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\crystal-heaven\
```

### Step 2 — Configure the database
Copy the example config file and fill in your credentials:
```bash
cp includes/config.example.php includes/config.php
```
Edit `includes/config.php`:
```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'crystal_heaven');
define('DB_USER', 'root');
define('DB_PASS', '');  // your MySQL password
```

### Step 3 — Import the database
Open **phpMyAdmin** → Create a new database named `crystal_heaven` → **Import** → select `database/crystal_heaven.sql`

### Step 4 — Run the app
Start **Apache** and **MySQL** in XAMPP, then open:
```
http://localhost/crystal-heaven/
```

---

## 👤 Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@ch.pk | password123 |
| Designer | designer@ch.pk | password123 |
| Customer | customer@ch.pk | password123 |

---

## 📁 Folder Structure

```
crystal-heaven/
├── api/
│   └── actions.php          # AJAX endpoints (cart + favorites)
├── assets/
│   ├── css/style.css        # All styles
│   └── js/app.js            # Frontend JS (toast, AJAX)
├── database/
│   └── crystal_heaven.sql   # Full schema + seed data
├── includes/
│   ├── config.example.php   # Config template (copy to config.php)
│   ├── db.php               # PDO connection
│   ├── auth.php             # Sessions, visitor token, helpers
│   ├── header.php           # Shared header / nav
│   ├── footer.php           # Shared footer
│   └── cards.php            # Card render helpers
├── screenshots/             # Project screenshots
├── index.php                # Home page
├── explore.php              # Design catalogue
├── design.php               # Design detail
├── shop.php                 # Furniture shop
├── designers.php            # Designer listings
├── booking.php              # Book a designer
├── favorites.php            # Saved items
├── cart.php                 # Shopping cart
├── login.php                # Sign in / Register
├── profile.php              # User profile & bookings
├── admin.php                # Admin panel
├── designer_dash.php        # Designer dashboard
└── README.md
```

---

## 🔄 How Per-Visitor Cart & Favorites Work

On first visit, a cookie `ch_visitor` is set with a unique token. All cart items and favorites are stored against this token — so guests can shop without an account. When they log in, their existing items are automatically linked to their account and carry over seamlessly.

---

## 🚀 Pages Overview

| Page | URL | Description |
|------|-----|-------------|
| Home | `/` | Hero, featured designs & products |
| Explore | `/explore.php` | Filterable design catalogue |
| Shop | `/shop.php` | Furniture & decor |
| Designers | `/designers.php` | Designer listings |
| Booking | `/booking.php?designer_id=1` | Book a designer |
| Favourites | `/favorites.php` | Saved designs & products |
| Cart | `/cart.php` | Shopping cart |
| Profile | `/profile.php` | User profile & bookings |
| Admin | `/admin.php` | Admin panel (admin only) |
| Designer Dash | `/designer_dash.php` | Designer dashboard |

---

## 🐛 Troubleshooting

**"Database connection failed"**
→ Check `includes/config.php` credentials and make sure MySQL is running in XAMPP.

**Blank page**
→ Enable error display in `php.ini`: set `display_errors = On`, restart Apache.

**Login fails for demo accounts**
→ Re-import `database/crystal_heaven.sql` to reset all demo data.

**Cart/favorites empty after login**
→ Make sure cookies are enabled in your browser.

---

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

---

Made with ❤️ by [Ayesha Faryal](https://github.com/i240019-star)
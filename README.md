# LuckyPick Lottery — README

A small full‑stack PHP demo of an online lottery experience. It includes authentication, a playable number‑pick flow, a personal dashboard, animated landing/blog pages, and a simple MySQL schema. Styling uses a modern dark theme with gradient backgrounds and subtle animations.

## Stack

- Frontend
  - Bootstrap 5.3 (CDN)
  - Font Awesome 6 (CDN)
  - Flag Icons 6 (CDN)
  - Google Fonts (Poppins)
  - Custom CSS: `assets/css/style.css`
  - Vanilla JS: `assets/js/script.js` (IntersectionObserver reveals, word-splitting animation, small helpers)
- Backend
  - PHP 8+ (plain PHP, no framework)
  - Sessions for auth
  - Routing via simple PHP pages
- Database
  - MySQL/MariaDB
  - Connection via `mysqli` (`config/db.php`)

## Features

- Sign up / Login / Logout with password hashing
- Home page with modern animated hero, sections, and dynamic lottery list
- Play flow: choose a lottery, pay securely, input numbers, server‑side validation, save ticket
- User Dashboard: welcome hero, quick stats, quick play shortcuts, recent tickets
- Blog page with animated carousel and “Famous Lotteries” cards (link to official sites)
- Consistent maroon theme and black footer on major pages

## Project structure

```
assets/
  css/style.css        # Main theme + animations
  js/script.js         # Reveal + text animations and small UX helpers
auth/
  login.php            # Login
  signup.php           # Registration
  logout.php           # Session destroy
config/
  db.php               # DB credentials + mysqli connection
includes/
  header.php           # <head>, navbar, CSS/JS CDNs, bootstrapping
  footer.php           # Footer + scripts
  init.php             # Session, DB boot, helpers, auth utilities
user/
  dashboard.php        # Authenticated user dashboard
index.php              # Landing page (public)
blog.php               # Blog-like page with carousel and famous lotteries
lucky_draw.php         # Info page for draws (public)
checkout.php           # Secure mock payment before ticket selection
play.php               # Play a selected lottery (auth + paid ticket required)
seed.php               # Optional DB seeding for example lotteries
```

## Database

Update `config/db.php` for your environment (defaults are XAMPP‑friendly):

```php
// config/db.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'lottery_db');
```

### Schema

Run the following SQL once on your MySQL server:

```sql
CREATE DATABASE IF NOT EXISTS lottery_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lottery_db;

-- Users
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Lotteries catalog
CREATE TABLE IF NOT EXISTS lotteries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(16) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  numbers_required INT NOT NULL,
  number_min INT NOT NULL,
  number_max INT NOT NULL
) ENGINE=InnoDB;

-- Secure card payments (mock processor)
CREATE TABLE IF NOT EXISTS card_payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  lottery_id INT UNSIGNED NOT NULL,
  cardholder_name VARCHAR(120) NOT NULL,
  billing_address VARCHAR(255) NOT NULL,
  card_brand VARCHAR(20) NOT NULL,
  card_last4 CHAR(4) NOT NULL,
  card_fingerprint CHAR(64) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
  payment_token CHAR(64) NOT NULL UNIQUE,
  ip_address VARCHAR(45),
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  consumed_at DATETIME DEFAULT NULL,
  CONSTRAINT fk_cp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_cp_lottery FOREIGN KEY (lottery_id) REFERENCES lotteries(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Player tickets
CREATE TABLE IF NOT EXISTS tickets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  lottery_id INT UNSIGNED NOT NULL,
  card_payment_id INT UNSIGNED NOT NULL,
  numbers VARCHAR(255) NOT NULL, -- e.g. "1-5-9-12-45"
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ticket_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_ticket_lottery FOREIGN KEY (lottery_id) REFERENCES lotteries(id) ON DELETE CASCADE,
  CONSTRAINT fk_ticket_payment FOREIGN KEY (card_payment_id) REFERENCES card_payments(id),
  INDEX (user_id),
  INDEX (lottery_id),
  INDEX (created_at)
) ENGINE=InnoDB;
```

Optionally seed example lotteries:

- Visit `/seed.php` in the browser (or run it via PHP CLI). It upserts X5, Y6, Z3 demo lotteries.

## Local setup (XAMPP / WAMP / LAMP)

1. Copy this folder into your web root (e.g., `C:\xampp\htdocs\demo lottery`).
2. Create the database and tables using the SQL above.
3. Configure DB credentials in `config/db.php`.
4. (Optional) Hit `/seed.php` once to populate example lotteries.
5. Open `http://localhost/demo%20lottery/`.
6. Create an account on `/auth/signup.php` and login to try the play flow.

## Environment assumptions

- PHP 8.1+
- MySQL 5.7+/MariaDB 10.4+
- OpenSSL enabled (for password hashing; standard on PHP 7+)

## Security notes

- All user input is validated server‑side; prepared statements are used for DB access.
- Passwords are hashed using `password_hash()`/`password_verify()`.
- Basic session‑based auth; consider adding CSRF tokens for forms if you extend it.

## Theming & animations

- Global theme variables and page‑level overrides live in `assets/css/style.css`.
- We provide a maroon gradient theme for index, lucky draw, blog, and auth/dashboard pages with a deep‑black footer.
- `assets/js/script.js` adds:
  - IntersectionObserver reveal animations for cards/sections
  - Word‑by‑word heading animation
  - Minor press/click feedback for cards

## External links (Famous Lotteries)

The blog’s “Famous Lotteries” cards open verified official sites in a new tab (see `blog.php`).

## Development tips

- To tweak page‑specific backgrounds, target the body class (e.g., `.page-index`, `.page-blog`, `.page-dashboard`).
- Use `path_depth_prefix()` to build relative links across nested directories.
- Use `set_flash()` / `get_flash()` for cross‑request notifications.

## License

This project is provided for educational/demo purposes. Use at your own risk.

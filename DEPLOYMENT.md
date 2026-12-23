# SODO Marketplace Deployment Guide

SODO Marketplace is a no-framework PHP, MySQL, Bootstrap 5, HTML, CSS, and vanilla JavaScript service marketplace application.

## Files Included

- `index.php` loads the single-page web application.
- `index.html` contains the responsive Bootstrap UI, JavaScript interactions, animations, and dark mode.
- `api.php` provides PHP/MySQL AJAX endpoints using PDO prepared statements.
- `includes/db.php` contains database connection settings.
- `includes/auth.php` contains PHP session helpers and route protection utilities.
- `sodo_marketplace.sql` creates the database schema and seed data.
- `assets/images/sodo-logo.svg` is the image logo used by the navbar.
- `uploads/` is reserved for future real file uploads.

## Local Setup

1. Copy the project folder into your PHP server root, for example `htdocs/sodo-marketplace` for XAMPP.
2. Create/import the database using phpMyAdmin or MySQL CLI:
   `mysql -u root -p < sodo_marketplace.sql`
3. Edit `includes/db.php` if your MySQL username, password, host, or database name is different.
4. Start Apache and MySQL.
5. Open `http://localhost/sodo-marketplace/index.php`.

## Seed Login

- Admin: `admin@sodo.com` / `password123`
- Customer: `customer@sodo.com` / `password123`
- Worker: `worker@sodo.com` / `password123`

## Production Notes

- Update database credentials in `includes/db.php`.
- Replace seed accounts with real credentials after import.
- Set secure file permissions on `uploads/`.
- Use HTTPS in production.
- Keep `Options -Indexes` enabled in `.htaccess` to prevent directory listing.

## Backend Mode

When MySQL is connected, `api.php` serves login, registration, categories, requests, worker jobs, reviews, and admin actions using PHP sessions and PDO prepared statements.
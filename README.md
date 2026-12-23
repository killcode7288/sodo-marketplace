# SODO Marketplace — Local Skilled Services Platform

A full-stack marketplace that connects customers in Ghana with local skilled workers (plumbers, electricians, carpenters, cleaners, mechanics and more).

## Features
- Three roles with their own dashboards: **customer**, **worker** and **admin**
- Customers post service requests; admins assign verified workers; workers manage their jobs
- Worker profiles with skills, location, ratings and verification status
- Secure login with PHP sessions and `password_hash` / `password_verify`
- AJAX API (`api.php`) using PDO prepared statements
- Responsive Bootstrap 5 UI with animations and dark mode

**Built with:** PHP, MySQL, Bootstrap 5, HTML, CSS, vanilla JavaScript (no framework)

## Run locally
1. Copy the folder into your PHP server root (e.g. `htdocs/` in XAMPP).
2. Import `sodo_marketplace.sql` into MySQL.
3. Update `includes/db.php` with your database details.
4. Open `http://localhost/sodo-marketplace/`.

Demo accounts (local only): `admin@sodo.com`, `customer@sodo.com`, `worker@sodo.com` — password `password123`.

See [DEPLOYMENT.md](DEPLOYMENT.md) for full setup notes.

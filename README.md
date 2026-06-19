# Njala MamiKoKa

“Find skills. Get services. Sharp sharp.”

Njala MamiKoKa is a mobile-first PHP/MySQL marketplace for nearby service providers, businesses, riders and mini-jobs. It includes authentication, role dashboards, GPS matching, bookings, quotations, completion codes, payment records, storefronts, applications, messaging, reviews, reports, administrator moderation and an offline PWA shell.

## Local XAMPP setup

1. Start Apache and MySQL in XAMPP.
2. Keep this folder at `C:\xampp\htdocs\Njala-MamiKoKa`.
3. Import `database/database.sql`, then `database/demo-data.sql` in phpMyAdmin.
4. Copy `config/local.example.php` to `config/local.php` and set the database credentials and a private setup key.
5. Open `http://localhost/Njala-MamiKoKa/`.
6. To create the first administrator, open `setup-admin.php`, use the private key, then remove that file from production hosting.

Demo accounts use password `MamiKoKa123!`. See [docs/XAMPP-SETUP.md](docs/XAMPP-SETUP.md) for details.

## Deployment

Upload the project files directly to the hosting `htdocs` folder. No npm, Composer or build command is required. See [docs/INFINITYFREE-SETUP.md](docs/INFINITYFREE-SETUP.md).

## Requirements

- PHP 8.0+ with PDO MySQL, mbstring and fileinfo
- MySQL 8 or MariaDB 10.4+
- Apache with `mod_rewrite`

## Project structure

```text
Njala-MamiKoKa/
├── api/                 # Public REST API entry point
├── app/                 # Protected bootstrap, helpers and route modules
│   └── routes/          # Routes grouped by application domain
├── assets/              # Canonical browser JavaScript and CSS
├── config/              # Database and environment configuration
├── database/            # Schema, upgrades and demonstration data
├── docs/                # Local and production deployment guides
├── icons/               # PWA icons
├── uploads/             # Validated user-uploaded images
├── views/               # Protected HTML application shell
├── index.php            # Front-controller for the application shell
├── setup-admin.php      # One-time administrator setup utility
├── manifest.webmanifest # PWA manifest
└── sw.js                # Offline application shell
```

`app/`, `config/`, `database/` and `views/` are blocked from direct HTTP access. The project root is the deployable Apache document root.

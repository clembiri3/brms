# BRMS - Business Registration and Management System

A web-based system for registering and managing SME business permits in Ghana.
Built for the NCC Education Level 5 Business IT Project.

## Tech Stack
- PHP 8.x (server-side logic, PDO for database access)
- MySQL 8.x (relational database)
- HTML5 / CSS3 (presentation)
- Vanilla JavaScript (client-side form validation)

## Folder Structure
```
brms/
├── admin/              Administrator-facing pages
│   ├── login.php
│   ├── dashboard.php
│   ├── pending.php     List of pending applications
│   ├── review.php      Approve/reject a single application or renewal
│   └── search.php      Search the business register
├── owner/              Business owner-facing pages
│   ├── register.php    Create an owner account
│   ├── login.php
│   ├── dashboard.php   List of the owner's businesses
│   ├── submit_registration.php
│   ├── request_renewal.php
│   └── certificate.php Printable registration certificate
├── config/
│   └── database.php    PDO database connection
├── includes/
│   ├── auth.php         Session & role-based access control
│   ├── functions.php    Helper functions
│   ├── header.php        Shared page header/nav
│   └── footer.php        Shared page footer
├── assets/
│   ├── css/style.css
│   └── js/validation.js
├── database/
│   └── brms.sql          Full database schema + seed admin account
├── index.php             Landing page
└── logout.php
```

## Setup Instructions (XAMPP / WAMP)

1. Copy the `brms` folder into your `htdocs` (XAMPP) or `www` (WAMP) directory.
2. Start Apache and MySQL from the XAMPP/WAMP control panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin) and import `database/brms.sql`.
   This creates the `brms` database, all five tables, and a seed administrator account.
4. Check `config/database.php` and update `$DB_USER` / `$DB_PASS` if your MySQL
   credentials differ from the XAMPP defaults (root / no password).
5. Visit `http://localhost/brms/index.php` in your browser.

## Default Administrator Login
- Email: `admin@brms.gh`
- Password: `admin123`

**Change this password (or create a new admin and delete the seed one) before
any real deployment.**

## Core User Flows
1. A business owner signs up, logs in, and submits a registration application.
2. The application appears in the administrator's Pending Applications queue.
3. The administrator reviews and approves or rejects it.
4. Once approved, the business owner can download a printable registration
   certificate and sees their business listed as "Approved" with an expiry date.
5. As the expiry date approaches (within 30 days), the business is automatically
   flagged "Due for Renewal"; the owner can then submit a renewal request, which
   the administrator confirms.

## Security Notes
- All passwords are hashed with PHP's `password_hash()` (bcrypt) and verified
  with `password_verify()` — never stored or compared in plain text.
- All database queries use PDO prepared statements with bound parameters to
  prevent SQL injection.
- Role-based access control (`require_owner()` / `require_admin()` in
  `includes/auth.php`) restricts each page to the correct user type.

## Known Limitations (see Chapter 6 of the project report)
- No integration with the Registrar General's Department or GRA databases.
- No live online payment gateway; renewals are confirmed manually by an admin.
- No automated email notifications (status changes are visible in-app only).

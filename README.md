# Retail Point-of-Sale (POS) System — CodeIgniter 4 Final Project

## Project Overview

An employee-operated retail POS system built for **IT0049 — Web System Technologies**. The application uses CodeIgniter 4 (PHP), MySQL, and the SB Admin 2 dashboard template. Employees can manage products and customers, process sales, track inventory, and print transaction receipts and reports. Customers are buyer records, not employee login accounts.

## Features

- Employee login/logout with hashed passwords and protected sessions.
- Staff account management, roles (Admin, Manager, Cashier), avatars, password updates, and archive/restore.
- Administrator-only staff management and additional protections for administrator accounts.
- Customer records with add/edit/archive/restore and walk-in checkout.
- Product inventory with images, pricing, stock levels, and archive/restore.
- Sales checkout, transaction history, automatic stock deduction, and printable receipts.
- Printable sales and inventory reports, including transaction/revenue and stock/value summaries.
- SB Admin 2 dashboard, sidebar navigation, and responsive forms and tables.

**Access note:** The app currently protects staff management for administrators. Other role-specific permissions should be verified before claiming complete cashier/manager separation.

## Technologies

- PHP and CodeIgniter 4
- MySQL / MariaDB
- Bootstrap 4 via SB Admin 2, Font Awesome, JavaScript
- XAMPP and phpMyAdmin for local development
- Composer for PHP dependencies

## Database

**Local database:** `pos_final_project_db`

Main tables: `users`, `customers`, `products`, `sales` (and any additional tables present in the current schema).

An SQL export is included at `app/Database/pos_final_project_db.sql`. **Before using it to deploy, regenerate it from the current working phpMyAdmin database and verify that it includes all current fields, especially `users.is_active` and `users.is_primary_admin`.** Do not publish a production database export containing real personal information or password hashes.

## Local Installation

1. Clone or download the project into `D:\xampp\htdocs\deGuzman\final_project` (or adjust the directory to match your environment).
2. Start Apache and MySQL in XAMPP.
3. Create the database `pos_final_project_db` in phpMyAdmin and import an up-to-date SQL export.
4. Run `composer install` in the project directory if the `vendor` directory is absent.
5. Copy `env` or `.env.example` to `.env` and configure your local `app.baseURL` and database connection. Never commit `.env`.
6. Ensure the application has write access to its `writable` directories and the intended public upload directories.
7. Visit `http://localhost/deGuzman/final_project/login` and sign in with a separately provisioned active staff account.

Local development URL: `http://localhost/deGuzman/final_project/`

## Security and Deployment

- Passwords are hashed and verified server-side.
- Protected routes require an active authenticated staff session.
- Staff-management routes require administrator access.
- Forms use CSRF tokens; verify the global CSRF filter remains enabled.
- Keep `.env`, hosting credentials, and private data out of Git.
- Use `CI_ENVIRONMENT = production`, HTTPS, and hosting-specific database credentials for the deployed site.
- Test upload paths, session storage, and CodeIgniter's public document root when deploying to InfinityFree.

## Testing Checklist

- Login, logout, and rejection of inactive accounts.
- Administrator access to staff management; cashier denial.
- Create/edit/archive/restore staff, products, and customers.
- Verify product image and staff avatar uploads.
- Process a sale, confirm stock deduction, and print the receipt.
- Verify sales and inventory totals and print previews.
- Re-test the complete workflow on the hosted site.

## Submission Links

- **Private GitHub repository:** [Add repository URL and grant the professor access if required]
- **Hosted website:** [Add final InfinityFree URL]

## Academic Information

**Course:** IT0049 — Web System Technologies  
**Project:** CodeIgniter 4 Retail POS Final Project  
**Framework:** CodeIgniter 4

Developed for academic demonstration and assessment.

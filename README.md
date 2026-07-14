# Atelier Orders

A self-hosted order tracker for tailoring shops and boutiques, built with vanilla PHP — a warm, light "atelier" design with serif headings, in contrast to the dark, data-dense dashboards typical of admin tools.

## Features

- **Customer measurement profiles** — chest, waist, hip, shoulder, sleeve, and inseam saved per client, so repeat orders never need re-measuring
- **Order pipeline** — each order moves through Measuring → Cutting → Stitching → Ready → Delivered, with a due date and quick filter by stage
- **Payment tracking** — price, advance paid, and an automatically derived Paid / Partial / Unpaid tag per order
- **Due-soon dashboard** — surfaces orders due within 5 days so nothing slips past the delivery date
- **Reports** — 6-month order-value trend and most popular garment types
- **Role-based auth** — Admin and Viewer roles with session-based access control

## Tech Stack

- PHP (PDO, prepared statements)
- MySQL
- Bootstrap 5 (structural/JS only — modals, grid)
- Chart.js
- Vanilla JS (AJAX, JSON endpoints under `/ajax`)
- Custom light design system (Playfair Display + Lato, no default Bootstrap theming)

## Architecture

A flat-file, framework-free PHP structure: pages render server-side PHP and talk to `/ajax/*.php` endpoints for mutations. Each AJAX endpoint accepts a POST form body and returns a `{ success, message, data }` envelope. Navigation is a restyled sidebar — kept as a sidebar (unlike a top-nav layout) since a tailoring shop's day-to-day work is order-list-heavy and benefits from a persistent, always-visible menu.

```
├── ajax/            # JSON API endpoints (customers, orders, users)
├── assets/          # CSS/JS (custom warm/boutique theme, no shared template)
├── includes/        # shared layout partials (sidebar + topbar)
├── config.php       # DB + site config (reads from env, falls back to local defaults)
├── db.php           # PDO connection singleton
├── functions.php    # shared helpers (status tags, money/date formatting)
├── install.php      # one-time DB installer (creates tables + first admin)
├── auth.php / login.php / logout.php
├── dashboard.php / customers.php / orders.php / reports.php / users.php
```

## Setup

1. Create a MySQL database.
2. Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` as environment variables (or edit the defaults in `config.php`).
3. Visit `install.php` once to create the schema and your first admin account, then delete or rename it.
4. Add a customer with their measurements, then create their first order from **Orders**.

## Screenshots

_Order pipeline, customer measurement profiles, and the order-value report — add screenshots here._

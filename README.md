# Clavio – Client Management & Invoicing Platform

Clavio is a multi-tenant web-based Client Management and Invoicing Platform designed for freelancers, independent consultants, small agencies, and growing service businesses.

It provides a centralized workspace to manage clients, track projects, generate invoices, record payments, and securely organize client documents.

Built with Laravel 12 and MySQL, Clavio uses a multi-tenant architecture that allows multiple independent businesses to operate on a shared platform while keeping their data isolated.

## Key Features

- **Multi-Tenant Architecture:** Separate workspaces and data isolation for independent business accounts.
- **Authentication:** Business owner registration, login, and session management.
- **Client Management:** Create, view, update, archive, and manage client records.
- **Project Tracking:** Organize client projects and monitor their progress.
- **Invoice Management:** Generate itemized invoices with automatic server-side calculations.
- **Payment Tracking:** Record payments and automatically update outstanding balances and invoice status.
- **Document Management:** Upload, organize, and securely access client-related documents.
- **Analytics Dashboard:** Monitor active clients, issued invoices, collected revenue, and outstanding balances.

## Technology Stack

| Category | Technology |
|---|---|
| Backend | PHP 8.2, Laravel 12 |
| Frontend | Blade, HTML, Tailwind CSS v4 |
| JavaScript | Vanilla JavaScript |
| Database | MySQL / MariaDB |
| ORM | Laravel Eloquent ORM |
| Build Tool | Vite |
| Charts | Chart.js |
| Development Environment | XAMPP |
| Version Control | Git |

## Architecture

Clavio follows the **Model-View-Controller (MVC)** architectural pattern.

- **Model:** Handles database interactions through Laravel Eloquent ORM.
- **View:** Uses Laravel Blade templates to render the user interface.
- **Controller:** Processes requests, validates input, enforces authorization, and coordinates application logic.

The application implements ownership-based access control to ensure that each business owner can access only their own records.

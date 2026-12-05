# APEX FURNITURE MANAGEMENT SYSTEM

## 1. Project Overview

The Apex Furniture Management System is a web-based application developed for Apex Custom Furniture & Commercial Interiors Ltd.

The system is designed to streamline business operations by managing clients, furniture orders, product categories, designs, production activities, inventory, invoices and payments through a centralized platform.

It provides role-based access to ensure that employees and clients can access functionality appropriate to their responsibilities.

## 2. Project Objectives

- Automate furniture order management.
- Maintain organized client records.
- Improve production task scheduling and tracking.
- Monitor inventory and material usage.
- Manage invoices and customer payments.
- Provide clients with access to their orders and invoices.
- Improve business reporting and operational efficiency.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel | Application framework |
| MySQL | Database management |
| Blade | Server-side templating |
| Bootstrap 5 | Responsive user interface |
| JavaScript | Frontend interactivity |
| Chart.js | Data visualization |
| Vite | Frontend asset management |
| Git and GitHub | Version control |

## 4. System Modules

- Dashboard and business statistics
- Client management
- Category management
- Order management
- Design management
- Production task management
- Inventory management
- Material usage tracking
- Invoice management
- Payment management
- Client portal
- Business reports
- User authentication and profile management

## 5. User Roles

The system supports six user roles:

| Role | Responsibilities |
|---|---|
| Administrator | Overall system management |
| Sales Manager | Client, category and order management |
| Designer | Design and category management |
| Craftsman | Production and inventory activities |
| Accountant | Invoice and payment management |
| Client | Access to personal orders and invoices |

Access is controlled through role-based middleware.

## 6. Installation and Configuration

### Requirements

- PHP 8.2 or later
- Composer
- Node.js and npm
- MySQL
- Git

### Clone the Repository

```bash
git clone https://github.com/delu2ted/APEX_Furniture.git
cd APEX_Furniture
```

### Install Dependencies

```bash
composer install
npm install
```

### Configure Environment

Copy the environment example:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure the database credentials in the `.env` file.

### Run Database Migrations

```bash
php artisan migrate
```

### Build Frontend Assets

```bash
npm run build
```

### Start the Application

```bash
php artisan serve
```

Open:

`http://127.0.0.1:8000`

## 7. Authentication

Users can log in using their registered email addresses and passwords.

New client registrations automatically receive the client role.

Internal roles should be assigned by an authorized administrator.

## 8. Testing

Run the automated test suite using:

```bash
php artisan test
```

The application passed 25 automated tests with 62 assertions during development.

## 9. Security Features

- User authentication
- Role-based authorization
- Password hashing
- Request validation
- CSRF protection
- Middleware-protected routes
- Client-specific record access

## 10. Version Control

The project is maintained using Git and GitHub.

Repository:

https://github.com/delu2ted/APEX_Furniture

## 11. Conclusion

The Apex Furniture Management System provides a centralized solution for managing furniture business operations. It integrates client management, order processing, production tracking, inventory management and financial administration into one application.
# Laravel Project Setup & Folder Structure Documentation

## Project Name

**Krishna Nursing and Paramedical Institute Website Pages**

## Project Purpose

This Laravel project is created to build three important website pages:

1. Privacy Policy Page
2. Terms & Conditions Page
3. Contact Us Page with enquiry form and consent checkbox

The Contact Us form includes an RCS-safe communication consent checkbox for call, SMS, RCS, promotional, and informational messages.

---

# 1. Required Tools

To run this Laravel project on Windows, the following tools are required:

## 1. Laravel Herd

Laravel Herd is used to run PHP and Laravel easily on Windows.

It provides:

* PHP
* Composer
* Local development environment
* NGINX service

## 2. Visual Studio Code

VS Code is used to open and edit the Laravel project files.

## 3. PHP

PHP is required to run Laravel.

Check PHP version:

```bash
php -v
```

## 4. Composer

Composer is the PHP package manager. Laravel uses Composer to install required packages.

Check Composer version:

```bash
composer -V
```

## 5. Browser

Any browser like Chrome, Edge, or Firefox is required to open the local website.

---

# 2. Project Setup Steps

## Step 1: Open Terminal

Open VS Code terminal or Windows PowerShell.

## Step 2: Go to Website Folder

```bash
cd "C:\Users\LENOVO\OneDrive\Desktop\Website"
```

## Step 3: Create Laravel Project

```bash
composer create-project laravel/laravel krishna-colleges
```

## Step 4: Go Inside Project Folder

```bash
cd krishna-colleges
```

## Step 5: Open Project in VS Code

```bash
code .
```

## Step 6: Run Laravel Project

```bash
php artisan serve
```

After running this command, Laravel will start on:

```text
http://127.0.0.1:8000
```

---

# 3. Project URLs

The project contains these pages:

```text
http://127.0.0.1:8000/privacy-policy
```

```text
http://127.0.0.1:8000/terms-and-conditions
```

```text
http://127.0.0.1:8000/contact-us
```

---

# 4. Laravel Folder Structure

Basic Laravel project structure:

```text
krishna-colleges/
│
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── vendor/
│
├── .env
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

---

# 5. Important Folders Explanation

## app/

The `app` folder contains the main backend logic of the Laravel application.

It includes:

```text
app/Http/Controllers/
app/Models/
```

### Controllers

Controllers handle backend logic.

Example use:

* Contact form submission
* Database save
* Email sending
* API handling

For static pages, controller is not compulsory.

---

## routes/

The `routes` folder contains route files.

Important file:

```text
routes/web.php
```

This file defines website URLs.

Example:

```php
Route::view('/contact-us', 'pages.contact-us');
```

This means:

```text
/contact-us URL will open contact-us.blade.php page
```

---

## resources/

The `resources` folder contains frontend files.

Important folder:

```text
resources/views/
```

All Laravel Blade files are stored here.

For this project:

```text
resources/views/layouts/app.blade.php
resources/views/pages/privacy-policy.blade.php
resources/views/pages/terms-and-conditions.blade.php
resources/views/pages/contact-us.blade.php
```

---

## public/

The `public` folder is directly accessible by the browser.

It is used for:

* Images
* CSS files
* JavaScript files
* Logo
* Favicon

Example logo path:

```text
public/images/logo.png
```

Use in Blade file:

```blade
<img src="{{ asset('images/logo.png') }}" alt="Logo">
```

---

## database/

The `database` folder is used for database-related files.

It contains:

```text
database/migrations/
database/seeders/
database/factories/
```

Migration files are used to create database tables.

For this project, database is optional because the current contact form is frontend-only.

---

## config/

The `config` folder contains Laravel configuration files.

Examples:

```text
config/app.php
config/database.php
config/mail.php
```

Beginner developers normally do not need to edit this folder unless required.

---

## storage/

The `storage` folder contains:

* Logs
* Cache files
* Uploaded/generated files

Error logs can be checked here:

```text
storage/logs/laravel.log
```

---

## vendor/

The `vendor` folder contains Laravel and Composer packages.

Do not edit this folder manually.

If this folder is missing, run:

```bash
composer install
```

---

# 6. Important Laravel Files

## .env

The `.env` file contains environment settings.

Examples:

```env
APP_NAME=Laravel
APP_URL=http://localhost
DB_CONNECTION=sqlite
```

This file is used for:

* App name
* App URL
* Database connection
* Mail settings
* API keys

Do not share production `.env` publicly.

---

## artisan

`artisan` is the Laravel command-line tool.

Common commands:

```bash
php artisan serve
```

Runs the Laravel project.

```bash
php artisan route:list
```

Shows all project routes.

```bash
php artisan optimize:clear
```

Clears cache.

```bash
php artisan make:controller ContactController
```

Creates a controller.

```bash
php artisan migrate
```

Runs database migrations.

---

## composer.json

This file contains PHP package dependencies.

To install dependencies:

```bash
composer install
```

---

# 7. Custom Files Created for This Project

## 1. Route File

```text
routes/web.php
```

This file contains routes for:

```text
/privacy-policy
/terms-and-conditions
/contact-us
```

---

## 2. Main Layout File

```text
resources/views/layouts/app.blade.php
```

This file contains common website layout:

* Header
* Logo
* Navigation menu
* Footer
* Common CSS/theme

All pages use this same layout.

---

## 3. Privacy Policy Page

```text
resources/views/pages/privacy-policy.blade.php
```

This page contains privacy policy content.

---

## 4. Terms & Conditions Page

```text
resources/views/pages/terms-and-conditions.blade.php
```

This page contains terms and conditions content.

---

## 5. Contact Us Page

```text
resources/views/pages/contact-us.blade.php
```

This page contains:

* Contact details
* Enquiry form
* Name field
* Mobile number field
* Email field
* Course selection
* Message field
* Required consent checkbox

---

# 8. Laravel Page Flow

When a user opens a URL:

```text
http://127.0.0.1:8000/contact-us
```

Laravel flow is:

```text
Browser URL
↓
public/index.php
↓
routes/web.php
↓
resources/views/pages/contact-us.blade.php
↓
Browser shows final page
```

---

# 9. Blade Template Explanation

Laravel uses Blade template files.

Blade files end with:

```text
.blade.php
```

Example:

```text
contact-us.blade.php
```

Blade allows HTML and Laravel syntax together.

Example:

```blade
{{ date('Y') }}
```

This prints the current year.

Example:

```blade
{{ route('contact.us') }}
```

This prints the URL of the contact page.

---

# 10. Layout Concept

Instead of writing header and footer again on every page, Laravel uses layout.

Main layout file:

```text
resources/views/layouts/app.blade.php
```

Inside layout:

```blade
@yield('content')
```

This means page-specific content will appear at this place.

Page file example:

```blade
@extends('layouts.app')

@section('content')
    Page content here
@endsection
```

This means:

* Use common layout
* Add page content inside layout

---

# 11. RCS-Safe Consent Checkbox

The Contact Us page includes a required consent checkbox.

Consent text:

```text
I agree and authorise to call/ send SMS/ RCS / Promotional/ Informational messages/notifications. This will override the registry with DNC/NDNC *
```

Important points:

* Checkbox is required.
* Checkbox is not pre-selected.
* User must manually select it before submitting.
* This is useful for RCS/SMS/promotional communication compliance.
* Privacy Policy and Terms pages are linked in the website.

---

# 12. Contact Form Status

Current contact form is frontend-ready.

Current form action:

```blade
<form action="#" method="POST">
```

This means the form is not connected to database, email, or CRM yet.

Developer can later connect this form with:

* Database
* Email notification
* CRM
* Google Sheet
* WhatsApp/RCS lead system

For backend connection, developer needs to create:

* ContactController
* POST route
* Database migration or email logic

---

# 13. Useful Commands for Developer

Run project:

```bash
php artisan serve
```

Check routes:

```bash
php artisan route:list
```

Clear cache:

```bash
php artisan optimize:clear
```

Install dependencies:

```bash
composer install
```

Generate app key:

```bash
php artisan key:generate
```

Run migration:

```bash
php artisan migrate
```

---

# 14. Handover Instructions

When sending this project to another developer, send the full project folder.

Before sending, these folders can be removed to reduce zip size:

```text
vendor
node_modules
```

The developer can reinstall dependencies by running:

```bash
composer install
```

Then create `.env` file:

For Windows:

```bash
copy .env.example .env
```

For Linux/Mac:

```bash
cp .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

Run project:

```bash
php artisan serve
```

Open in browser:

```text
http://127.0.0.1:8000
```

---

# 15. Final Project Summary

This Laravel project includes three static website pages:

1. Privacy Policy
2. Terms & Conditions
3. Contact Us

The project uses:

* Laravel Blade views
* Common layout file
* Theme-based design
* Contact form UI
* RCS-safe consent checkbox
* Simple route-based page loading

The project is ready for frontend review and can be handed over to a backend developer for form submission integration.

# Sembark Tech - URL Shortener (Laravel 11)

This project is a multi-company URL Shortener built using Laravel 11 as part of the Sembark Backend Developer Assignment.

---

## 🚀 Features

- Multi-company SaaS architecture
- Role based access:
  - SuperAdmin
  - Admin
  - Member
- Invitation system
- URL shortener
- Public short URL redirect
- Feature tests included

---

## 👤 Roles & Permissions

| Role | Permissions |
|------|-------------|
| SuperAdmin | Can invite Admin to new company, can see all URLs |
| Admin | Can invite Admin/Member in own company, can create URLs |
| Member | Can create URLs and view own URLs only |

SuperAdmin **cannot create short URLs**.

---

## 🛠 Tech Stack

- PHP 8+
- Laravel 11
- MySQL
- Laravel Breeze (Auth)
- PHPUnit (Testing)

---

## ⚙️ Setup Instructions

### 1️⃣ Clone Project


### 2️⃣ Install Dependencies
composer install
npm install
npm run build


### 3️⃣ Environment Setup
Copy env file:
cp .env.example .env


Update database in `.env`:
DB_DATABASE=sembark_url_shortener
DB_USERNAME=root
DB_PASSWORD=


### 4️⃣ Generate App Key
php artisan key:generate


### 5️⃣ Run Migrations
php artisan migrate


### 6️⃣ Create SuperAdmin
php artisan db:seed --class=SuperAdminSeeder


SuperAdmin Login:
Email: super@admin.com
Password: password


### 7️⃣ Run Project
php artisan serve


---

## 🔗 How URL Shortener Works

Create URL → database me short_code generate hota hai  
Public redirect route:
http://127.0.0.1:8000/{short_code}


Example:
http://127.0.0.1:8000/abc123


---

## 🧪 Run Tests

php artisan test


All required assignment tests are implemented.

---

## 🤖 AI Usage

Used ChatGPT for:
- Understanding Eloquent relationships
- Writing PHPUnit feature tests
- Debugging Laravel middleware & routing

All logic and implementation was manually written and understood.

---

## 📌 Submission

Public GitHub repository link should be shared with Sembark Tech.
# YAKHTIMOON

YAKHTIMOON is a **Laravel 11** + **React** web application which specialized for Quranic course that focuses on teaching Quran memorization and essential Islamic studies.  
It supports **Sanctum authentication** for both students and instructors, course creation and updates via API, file uploads, and email notifications via **Mailtrap**.

---

## Features

-   Laravel 11 backend with RESTful API
-   Sanctum authentication for students and instructors
-   React frontend (Vite-based)
-   Course management (create, update, list)
-   File uploads using FormData
-   MySQL database
-   Storage linking for uploaded files
-   Email sending via Mailtrap (for testing and development)

---

## Requirements

Make sure you have installed:

-   **PHP** >= 8.2
-   **Composer** >= 2.x
-   **MySQL** (or another supported database)
-   **Node.js** >= 18 & **npm** or **yarn**
-   **Git**
-   **Laravel CLI** (via Composer)

---

## Installation Steps

### 1. Clone the repository

```bash
git clone https://github.com/your-username/quran_course.git
cd quran_course

2. Install backend dependencies
composer install

3. Install frontend dependencies
npm install
# or
yarn install

Update .env with:
Database credentials:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

Sanctum configuration:
APP_URL=http://127.0.0.1:8080
FRONTEND_URL=http://localhost:3000

Mailtrap email configuration:
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=example@example.com
MAIL_FROM_NAME="YAKHTIMOON"

5. Generate application key
php artisan key:generate

6. Run migrations
php artisan migrate

7. Link storage for public file access
php artisan storage:link

Running the Project
php -S localhost:8080 -t public
Frontend (React + Vite)
npm run dev
# or
yarn dev

Authentication Flow (Sanctum)
1-User logs in via /api/login (students or instructors).
2-Laravel issues a Sanctum token.
3-React frontend stores the token in localStorage.
4-All protected API requests include:
Authorization: Bearer <token>
Example API Endpoints
Login
POST /api/login
Content-Type: application/json

{
  "email": "moaz@gmail.com"
  "password": "11111111"
}

```

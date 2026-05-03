# 🚀 Run Instructions - Blogpost Application

This document provides step-by-step instructions for setting up and running the Blogpost application on a local development environment.

## 🛠️ System Requirements
*   **PHP:** 8.2 or higher
*   **Composer:** Latest version
*   **Node.js & NPM:** (For asset compilation)
*   **SQLite:** (Default database)

## 📦 Installation Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/AhmadAmmarDev/blogpost.git
   cd blogpost
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install Frontend Dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   Copy the example environment file and generate the application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Initialization**
   The project uses **SQLite**. The seeder will create an admin and a regular user for testing.
   ```bash
   # Create the sqlite file if it doesn't exist
   touch database/database.sqlite

   # Run migrations and seed the database
   php artisan migrate --seed
   ```

## 🏃 Running the Application

You need to run two separate processes:

1. **Start the PHP Server** (Backend)
   ```bash
   php artisan serve
   ```
   *The app will be available at: http://127.0.0.1:8000*

2. **Start the Vite Dev Server** (Frontend Assets)
   ```bash
   npm run dev
   ```

## 🔐 Login Credentials

Use these seeded accounts to test the application:

### 👤 Admin User (Full Access)
*   **Email:** `admin@example.com`
*   **Password:** `password`
*   **Capabilities:** Can create, view, edit, and delete **any** post.

### 👥 Regular User (Restricted)
*   **Email:** `user@example.com`
*   **Password:** `password`
*   **Capabilities:** Can create and view posts. Can only edit/delete their **own** posts.

## 🏗️ Technology Stack
*   **Framework:** Laravel 12.x
*   **Styling:** Tailwind CSS 4.x
*   **Build Tool:** Vite 7.x
*   **Database:** SQLite
*   **Starter Kit:** Laravel Breeze (Blade/Tailwind)

---
**Note:** Ensure your `php.ini` has the `mbstring`, `openssl`, and `sqlite3` extensions enabled.

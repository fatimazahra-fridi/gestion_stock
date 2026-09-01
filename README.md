# 📦 Gestion de Stock (Stock Management System)

A Laravel-based web application designed to manage inventory, track stock levels, and streamline product and category operations efficiently.

---

## 🚀 Key Features

* **Dashboard & Analytics:** Overview of stock status, low stock alerts, and summary metrics.
* **Product Management:** Add, update, view, and delete inventory items.
* **Category Organization:** Categorize products for easier filtering and searching.
* **Stock Tracking:** Monitor incoming and outgoing stock updates in real time.

---

## 🛠️ Tech Stack

* **Framework:** [Laravel](https://laravel.com/)
* **Language:** PHP 8.2+
* **Frontend:** Vite, Blade Templates, Tailwind CSS / Bootstrap
* **Database:** MySQL

---

## 📋 Prerequisites

Ensure you have the following tools installed locally before proceeding:

* PHP >= 8.2
* Composer
* Node.js (v18+) & NPM
* MySQL Database Server

---

## ⚙️ Installation & Setup

Follow these steps to set up and run the application locally:

### 1. Clone the Repository
```bash
git clone [https://github.com/fatidevt/gestion_stock.git](https://github.com/fatidevt/gestion_stock.git)
cd gestion_stock
2. Install Dependencies
Install PHP dependencies:

Bash
composer install
Install Node.js dependencies:

Bash
npm install
3. Environment Configuration
Copy the .env.example file to create your local .env file:

Bash
cp .env.example .env
Open .env in your text editor and update your database credentials:

Extrait de code
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_stock
DB_USERNAME=root
DB_PASSWORD=
4. Generate Application Key
Bash
php artisan key:generate
5. Database Setup & Migration
Run the database migrations (and seeders if applicable):

Bash
php artisan migrate
🏃 Running the Application
Start the Laravel development server:

Bash
php artisan serve
In a separate terminal window, compile frontend assets:

Bash
npm run dev
Visit the application in your browser at: http://127.0.0.1:8000

📄 License
This project is open-source software licensed under the MIT License.

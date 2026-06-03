# 📦 Inventory Management System (Laravel)

A powerful and scalable **Inventory Management System** built with **Laravel**, designed to efficiently manage products, stock, suppliers, sales, and reporting in real time.

---

## 🚀 Features

- 📦 **Product Management**
  - Add, update, delete products
  - Product categories & details

- 📊 **Stock Management**
  - Real-time stock tracking
  - Low stock alerts
  - Stock in / stock out history

- 🧾 **Sales Management**
  - Create and manage sales invoices
  - Auto stock deduction on sale

- 🏷 **Purchase Management**
  - Manage supplier purchases
  - Auto stock increase on purchase

- 👤 **User & Role Management**
  - Admin and staff roles
  - Secure authentication system

- 📈 **Reports & Analytics**
  - Sales reports
  - Stock reports
  - Profit tracking

---

## 🛠 Tech Stack

- **Backend:** Laravel (PHP Framework)
- **Database:** MySQL
- **Frontend:** Blade / Bootstrap / Tailwind (optional)
- **Authentication:** Laravel Auth
- **Architecture:** MVC Pattern

---

## ⚙️ How It Works

1. Admin adds products and categories  
2. Stock is added via purchases  
3. Sales automatically reduce stock  
4. System tracks all transactions  
5. Reports generated for business insights  

---

## 📊 Core Modules

- Product Module  
- Category Module  
- Supplier Module  
- Purchase Module  
- Sales Module  
- Stock Module  
- Reports Module  

---

## 🔧 Installation

```bash
git clone https://github.com/your-username/inventory-management-system.git
cd inventory-management-system
composer install
npm install && npm run dev
cp .env.example .env
php artisan key:generate

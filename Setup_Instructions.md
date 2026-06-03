# Inventra - Inventory Management System

The project has been successfully completed in `c:\laragon\www\inventory-system`.

## Features Implemented:
1. **Laravel 10 Backend API**: Complete RESTful API for Authentication, Products, Categories, Suppliers, and Stock Logs.
2. **Vanilla JS Frontend**: Clean layout separated through views, using purely HTML5, Custom CSS, Bootstrap 5 (CDN), and Vanilla JavaScript (AJAX/Fetch API call).
3. **Relationships**: Eloquent associations configured across Models (Products hasOne Category/Supplier and hasMany StockLogs properly defined).
4. **Dashboard**: Live charts powered by Chart.js fetching stats and low-stock data.

## Setup Instructions

Since you are running inside Laragon, follow these instructions to use the application:

1. **Access the Application**:
   Laragon automatically maps your folders. Open your browser and navigate to:
   - `http://inventory-system.test` 
   - *(or start it via `php artisan serve` if you prefer localhost:8000)*

2. **Login details (Seeded Users)**:
   The database has been seeded with dummy data to test out immediately!
   - **Email:** `admin@admin.com`
   - **Password:** `password`

3. **Managing Stock and Data**:
   - Creating a **Product** will require a Category and optionally a Supplier.
   - Recording a **Stock Over/In** movement from the Reports tab will automatically adjust the `quantity` of the corresponding product in the database.

> If you want to recreate or wipe the datbase, run: `php artisan migrate:fresh --seed` in the `c:\laragon\www\inventory-system` folder.

Enjoy your new Inventory system!

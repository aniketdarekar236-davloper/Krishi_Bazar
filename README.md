# Krishi Bazar - Digital Agro Market

## Project Overview
Krishi Bazar is a web-based platform connecting farmers with agricultural product suppliers. Farmers can browse and order seeds, fertilizers, pesticides, and organic products from shopkeepers in their area.

## Tech Stack
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (XAMPP/WAMP)

## Features

### For Farmers
- Register and login
- Browse products by category
- Add to cart and place orders
- View order history
- Manage profile

### For Shopkeepers
- Login (added by admin)
- Add/delete products with images
- View and manage orders (approve/reject)
- View customer list
- Shop profile

### For Admin
- Login
- Manage shopkeepers
- Add shopkeepers
- View all products and orders
- Delete shopkeepers/products

## Installation

1. **Install XAMPP** (or any local server)

2. **Copy project to htdocs**
   ```
   C:\xampp\htdocs\krishi-bazar\
   ```

3. **Create Database**
   - Open phpMyAdmin
   - Create database: `krishi_bazar`
   - Import the SQL file from `database/krishi_bazar.sql`

4. **Configure Database**
   - Open `config.php`
   - Update credentials if needed:
   ```php
   $host = 'localhost';
   $username = 'root';
   $password = '';
   $database = 'krishi_bazar';
   ```

5. **Create Uploads Folder**
   - Create folder: `uploads/products/`

6. **Run**
   - Start Apache and MySQL
   - Go to: `http://localhost/krishi-bazar/`

## Default Login
- **Admin**: `admin` / `admin123`
- Shopkeepers are added by admin
- Farmers need to register

## Folder Structure
```
krishi-bazar/
├── uploads/products/     # Product images
├── config.php           # Database config
├── index.php            # Landing page
├── admin_login.php      # Admin login
├── admin_dashboard.php  # Admin panel
├── shopkeeper_login.php # Shopkeeper login
├── shopkeeper_dashboard.php
├── farmer_login.php     # Farmer login
├── farmer_register.php
├── farmer_dashboard.php
├── farmer_orders.php
├── farmer_profile.php
├── place_order.php
├── add_shopkeeper.php
├── add_product.php
└── README.md
```

## Security Note
This is a basic implementation. For production, consider:
- Use password hashing (password_hash) instead of MD5
- Implement sessions instead of URL parameters
- Add CSRF protection
- Validate all inputs properly
- Use prepared statements



---

**Developer**: Darekar Aniket
**GitHub**: https://github.com/yourusername/krishi-bazar

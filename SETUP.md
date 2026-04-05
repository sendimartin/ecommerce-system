# E-Commerce System Setup Guide

## Prerequisites
- XAMPP (or similar) with Apache, PHP, and MySQL installed
- PHP 7.2 or higher

## Setup Instructions

### 1. Database Setup
1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Go to the "SQL" tab
3. Copy and paste the contents of `database/setup.sql`
4. Click "Go" to execute

This will:
- Create the `ecommerce_users` database
- Create all necessary tables (users, products, cart, orders, order_items)
- Insert a sample admin user (email: admin@store.com, password: admin123)

### 2. Verify Installation
1. Ensure the project is in `C:\xampp\htdocs\ecommerce-system`
2. Start XAMPP (Apache and MySQL)
3. Navigate to `http://localhost/ecommerce-system`
4. You should be redirected to the login page

### 3. Default Users
After running setup.sql, you have one admin user:
- **Email**: admin@store.com
- **Password**: admin123

### 4. Features
- **Buyers**: Can browse products and add to cart
- **Sellers**: Can add products for approval
- **Admins**: Can approve/reject products and manage the system

### 5. File Structure
- `index.php` - Entry point (redirects based on user role)
- `frontend/` - HTML/CSS/JS files for the user interface
- `backend/` - PHP API endpoints for all operations
- `database/` - Database schema

### 6. Common Endpoints
- Login: `backend/auth/login.php`
- Register: `backend/auth/register.php`
- Get Products: `backend/products/get_products.php`
- Add to Cart: `backend/cart/add_to_cart.php`
- View Cart: `backend/cart/view_cart.php`
- Checkout: `backend/orders/checkout.php`

## Troubleshooting

### Database Connection Issues
- Make sure MySQL is running
- Verify database name is `ecommerce_users`
- Check username (default: root) and password (default: empty)

### 404 Errors
- Verify the project path is `C:\xampp\htdocs\ecommerce-system`
- Check that XAMPP Apache is running

### Product Images Not Showing
- Add product images to `frontend/images/` folder
- Update the filename in the product's image field

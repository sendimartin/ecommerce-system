# E-Commerce System

A full-stack e-commerce platform built with PHP and JavaScript.

## Quick Start

### 1. Prerequisites
- XAMPP (Apache, PHP 7.2+, MySQL)
- The project folder at `C:\xampp\htdocs\ecommerce-system`

### 2. Database Setup
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Copy and paste the SQL from `database/setup.sql`
3. Execute the query

**Default Admin Credentials:**
- Email: `admin@store.com`
- Password: `admin123`

### 3. Start the System
1. Start XAMPP (Apache + MySQL)
2. Navigate to: `http://localhost/ecommerce-system`
3. You'll be redirected to login

## User Roles

### Buyer
- Browse approved products
- Add items to cart
- Checkout and place orders

### Seller
- Add products for approval
- View product status
- After approval, products are visible to buyers

### Admin
- Approve or reject seller products
- Manage the platform

## File Structure
```
├── index.php                 # Main entry point
├── backend/                  # API endpoints
│   ├── auth/                 # Login/Register
│   ├── products/             # Product management
│   ├── cart/                 # Shopping cart
│   ├── orders/               # Checkout
│   └── config/db.php         # Database config
├── frontend/                 # Web UI
│   ├── index.html            # Buyer store
│   ├── seller_dashboard.html # Seller interface
│   ├── admin_dashboard.html  # Admin interface
│   └── *.js/css              # Styling and logic
└── database/
    └── setup.sql             # Database schema
```

## Database Tables

- **users** - Stores user accounts (buyers, sellers, admins)
- **products** - Product catalog with approval status
- **cart** - Shopping cart items
- **orders** - Order history
- **order_items** - Individual items in orders

## Troubleshooting

**Blank page or redirected to login?**
- Ensure MySQL is running
- Check that `ecommerce_users` database exists
- Verify `backend/config/db.php` has correct credentials

**Can't login?**
- Use default admin: `admin@store.com` / `admin123`
- Or register a new account

**Products not showing?**
- Login as admin
- Check admin dashboard for pending products
- Approve them to make them visible

## API Endpoints

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `backend/auth/login.php` | POST | User login |
| `backend/auth/register.php` | POST | New account |
| `backend/products/get_products.php` | GET | List approved products |
| `backend/products/add_product.php` | POST | Seller adds product |
| `backend/products/get_pending_products.php` | GET | Admin views pending |
| `backend/products/approve_product.php` | POST | Admin approves |
| `backend/cart/add_to_cart.php` | POST | Add to cart |
| `backend/cart/view_cart.php` | GET | View cart |
| `backend/cart/remove_from_cart.php` | POST | Remove from cart |
| `backend/orders/checkout.php` | POST | Place order |

## Security Notes

- Passwords are hashed with `PASSWORD_DEFAULT` (bcrypt)
- Database inputs are escaped with `real_escape_string()`
- Session-based authentication
- Role-based access control

For production use, consider:
- Using prepared statements instead of escaping
- Enabling HTTPS
- Implementing CSRF tokens
- Adding rate limiting

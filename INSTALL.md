# 🚀 Textile Haven - Installation Guide

## Quick Setup (5 minutes)

### 1. Prerequisites

- ✅ XAMPP installed and running
- ✅ Apache and MySQL started
- ✅ PHP 7.4+ with PDO MySQL extension

### 2. Database Setup

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create new database: `textile_haven`
3. Import file: `database/schema.sql`
4. ✅ Database ready!

### 3. Project Setup

1. Place project in: `C:\xampp\htdocs\textile-haven\`
2. ✅ Project ready!

### 4. Access Website

- **Home Page**: `http://localhost/textile-haven/`
- **Admin Panel**: `http://localhost/textile-haven/admin/products.php`
  - Email: `admin@textilehaven.com`
  - Password: `admin123`

## 🎯 What You Get

✅ **Beautiful Home Page** with featured products  
✅ **Products Page** with search and pagination  
✅ **Shopping Cart** functionality  
✅ **Admin Dashboard** for product management  
✅ **User Authentication** system  
✅ **Mobile Responsive** design

## 🔧 If Something Doesn't Work

### Products Not Showing?

1. Check PDO MySQL extension: `php -m | grep pdo`
2. Restart Apache in XAMPP
3. Clear browser cache: Ctrl+F5

### Admin Can't Login?

1. Verify database has admin user
2. Check password: `admin123`
3. Ensure session is working

### Database Connection Failed?

1. Check MySQL is running
2. Verify database `textile_haven` exists
3. Check credentials in `includes/db.php`

## 📁 Final File Structure

```
textile-haven/
├── admin/products.php      # Admin dashboard
├── auth/                   # Login/register/logout
├── includes/               # Database, header, footer
├── models/                 # User, Product, Cart classes
├── database/schema.sql     # Database setup
├── index.php              # Home page
├── products.php           # Products listing
├── cart.php               # Shopping cart
└── README.md              # Documentation
```

## 🎉 You're Ready!

Your Textile Haven e-commerce website is now fully functional!

- **Browse Products**: Home page and products page
- **Manage Inventory**: Admin dashboard
- **Shopping Cart**: Add/remove items
- **User Accounts**: Login/signup system

**Happy Shopping!** 🛍️

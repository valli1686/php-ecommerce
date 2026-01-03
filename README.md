# php-ecommerce
# PHP E-Commerce Website

This e-commerce platform is designed for **Customers** and **Admins** to handle shopping and management functionalities. It is built using **PHP, MySQL, HTML, and CSS** without any JavaScript.

---

## Project Overview

The platform is divided into **User Section**, **Admin Section**, **Database Section**, **Flow of the Website**, and **Security Measures**.

---

### 1. User Section

**How users interact with the website:**

**1.1. Registration**  
- Users can create an account on `register.php` by providing their name, email, and password.  
- Allows access to personalized features like the shopping cart.

**1.2. Login and Logout**  
- **Login:** `login.php` using email and password.  
- **Logout:** `logout.php` ends the session securely.

**1.3. View Products**  
- Products are displayed on the homepage (`index.php`) with names, prices, descriptions, and images.

**1.4. Add Products to Cart**  
- Users click "Add to Cart" on `index.php`.  
- Items are recorded in the cart for the logged-in user.

**1.5. Manage Cart**  
- `cart.php` lets users view, update, or remove items.  
- Shows total cost of selected products.

---

### 2. Admin Section

**How admins manage the platform:**

**2.1. Admin Login and Logout**  
- **Login:** `admin/login.php` with admin credentials.  
- **Logout:** `admin/logout.php` ends the session securely.

**2.2. Admin Dashboard**  
- `admin/dashboard.php` provides a control panel to manage products.

**2.3. Add Products**  
- `admin/add_product.php` allows adding products with details and image upload.

**2.4. Manage Products**  
- `admin/manage_products.php` shows all products in a table with options to:  
  - Edit product details  
  - Delete products from the store

---

### 3. Database Section

**Database tables and purpose:**

**3.1. users table**  
- Stores usernames, emails, hashed passwords.  
- `role` field differentiates between customers (`user`) and admins (`admin`).

**3.2. products table**  
- Contains product details: names, prices, descriptions, image filenames.

**3.3. cart table**  
- Tracks items added to users' carts.  
- Links users to products and stores quantity of each item.

---

### 4. Flow of the Website

**How actions work:**

**4.1. User Registration**  
- Input validated → password hashed → data saved in `users` table.

**4.2. User Login**  
- System verifies credentials → starts a session → personalized access.

**4.3. Add Product to Cart**  
- Product saved in `cart` table linked to user ID.

**4.4. Admin Adds Product**  
- Image uploaded → product saved in `products` table → displayed on homepage.

**4.5. Admin Deletes Product**  
- Product removed from `products` table → unavailable on website.

---

### 5. Security Measures

**How the website ensures safety:**

**5.1. Password Security**  
- Passwords hashed using `password_hash()` before storing in the database.

**5.2. Session Management**  
- Sessions track logged-in users:  
  - Customers: `$_SESSION['user_id']`  
  - Admins: `$_SESSION['admin_id']`  
- Restricts access to sensitive pages.

**5.3. Admin Access Security**  
- Admin login checks the `role` field to allow only admins in the control panel.

---

## How to Use This Guide

- Understand **how users and admins interact** with the platform.  
- Learn **how the database stores and retrieves data**.  
- Follow the **flow of actions** across the website.  
- For detailed implementation, check the **individual PHP files** for each feature.

---

**Author:** Valli

A fully functional PHP-based eCommerce website featuring product listings, shopping cart, user authentication, and checkout functionality. Built with PHP, MySQL, HTML, CSS, this project demonstrates the development of a dynamic online store with a responsive interface and database integration.

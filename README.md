# PHP E-Commerce Project (Lite Version)

A lightweight **PHP & MySQL eCommerce application** with fully functional user authentication, product management, categories, orders, and admin dashboard. Built with **Bootstrap 5**, **Inter font**, and responsive modern design.

## 🌟 Features

### User Features:
- User registration and login with secure password hashing.
- Password reset via OTP/email system.
- Browse products by categories.
- Add products to cart and checkout.
- View order history.

### Admin Features:
- Admin login with role-based access.
- Manage products, categories, and stock.
- View and manage customer orders.
- Update shop settings (SMTP, meta info, etc.).

### Core Functionalities:
- Secure session handling.
- Order management with separate `orders` and `order_items` tables.
- Settings table for site-wide configurations.
- Responsive design with **Bootstrap 5**.
- Elegant UI using **Inter font** and gradient buttons.

---

## 🗂 Database Schema

The project uses 8 main tables:

1. **roles** – User roles (admin, customer)  
2. **users** – User accounts, hashed passwords, role association  
3. **categories** – Product categories  
4. **products** – Product info (name, price, image, stock, details)  
5. **orders** – Order summary for each user  
6. **order_items** – Detailed items for each order  
7. **password_resets** – OTP/email reset system  
8. **settings** – Site/shop configurations

> Foreign keys and constraints ensure referential integrity.

---

## 🚀 Installation

1. Clone the repository:

```bash
git clone https://github.com/yourusername/php-ecommerce-lite.git

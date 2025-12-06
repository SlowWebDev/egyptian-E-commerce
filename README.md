# egyptian E-commerce 

A modern, professional e-commerce platform built with Laravel 11 and TailwindCSS. This project features a complete shopping experience, including a dynamic product catalog, shopping cart, order management system, and a powerful administration panel.

## Features

### User Features
-   **Modern UI/UX**: Responsive design built with TailwindCSS.
-   **Product Catalog**: Browse products with filtering (Category, Price) and search.
-   **Product Details**: High-quality image galleries, related products, and reviews.
-   **Shopping Cart**: Session-based cart with real-time updates.
-   **Checkout System**: Streamlined checkout process with order validation.
-   **Contact Form**: Integrated contact form with rate limiting and admin notifications.

### Admin Panel
-   **Dashboard**: Overview of orders, products, and activity.
-   **Product Management**: Create, edit, delete, and publish products.
-   **Order Management**: View orders, update status (New -> Processing -> Delivered), and manage stock.
-   **Bulk Actions**: Bulk delete, publish, and draft products.
-   **Security**: 2FA (Two-Factor Authentication), device tracking, and activity logs.
-   **Settings**: Manage site content (Home, About, Contact) dynamically.

## Technology Stack

-   **Backend**: PHP 8.2+, Laravel 11
-   **Frontend**: Blade Templates, TailwindCSS, Alpine.js
-   **Database**: MySQL / MariaDB
-   **Testing**: PHPUnit (Feature & Unit Tests)

## Installation

1.  **Clone the repository**
    ```bash
    git clone https://github.com/SlowWebDev/ecommerce-eg.git
    cd ecommerce-eg
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install && npm run build
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your database settings in .env*

4.  **Database Migration & Seeding**
    ```bash
    php artisan migrate --seed
    ```

5.  **Run the Application**
    ```bash
    php artisan serve
    ```

## License & Usage Rights

**© All Rights Reserved.**

This project is **Source Available** software. It is **NOT** Open Source.

### You ARE allowed to:
-   View the source code for educational purposes.
-   Clone and run the project locally for personal testing and learning.

### You are NOT allowed to:
-   Modify the source code.
-   Distribute, sublicense, or sell copies of the software.
-   Use this software for any commercial purpose (e.g., running a store, selling the code to a client).
-   Use this codebase as a starting point for a commercial product.

**By accessing or using this code, you agree to these terms.**

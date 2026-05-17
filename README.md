# 🛍️ E-Commerce RESTful API Backend

A powerful, secure, and scalable backend RESTful API built to power modern e-commerce platforms. This project is developed using the **Laravel Framework**, adhering to the MVC architecture pattern, clean code principles, and standard database design practices to handle complex transactional data efficiently.

## 🚀 Features
* **Authentication & Authorization:** Secure user registration, login, and token-based API authentication (using Laravel Sanctum/Passport).
* **Product & Inventory Management:** Complete CRUD endpoints for products, multi-level categories, stock management, and product variants.
* **Shopping Cart & Checkout System:** Endpoints to manage user sessions for carts, calculate totals, and handle checkout logic.
* **Order Tracking & Transactions:** Relational database schemas structured to handle orders, invoice generation, and status updates.
* **Modern API Standards:** Structured JSON responses, proper HTTP status codes, pagination, and request validation rules.

## 🏗️ Architecture & Project Structure
This repository follows the official Laravel structure, organized for optimal maintainability:
* `app/` - Contains core application logic including Models, Controllers, Middleware, and Business Rules.
* `database/` - Houses structural migrations, database seeders, and factory configurations.
* `routes/api.php` - Stores all accessible stateless REST API endpoint declarations.
* `tests/` - Contains unit and feature tests ensuring the stability of critical e-commerce flows.

## 🛠️ Tech Stack
* **Framework:** Laravel (PHP)
* **Dependency Manager:** Composer
* **Styling & Scaffolding Tooling:** Bootstrap (for basic administrative interfaces if integrated)

## 🔧 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/fzuhdi79-coder/api-ecommerce.git](https://github.com/fzuhdi79-coder/api-ecommerce.git)
   cd api-ecommerce
2. **Install dependencies:**
   ```bash
   composer install

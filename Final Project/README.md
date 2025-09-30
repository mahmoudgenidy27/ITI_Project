# E-commerce (PHP + MySQL)

Simple full-stack e-commerce built with PHP, MySQL, HTML, CSS, and JS.

## Prerequisites
- PHP 8+
- MySQL 5.7+/8+
- Apache/XAMPP or PHP built-in server

## Setup
1) Import schema:
- Open your MySQL client and run the contents of `schema.sql` (creates DB `ecommerce`).

2) Configure DB:
- Update `config.php` with your MySQL credentials if needed (host/user/pass).

3) Create an admin account (optional):
```sql
INSERT INTO ecommerce.users (name, email, password, role)
VALUES ('Admin', 'admin@example.com', '$2y$10$8Z3x2lU2CwqI1jEur1x6x.2zX9K5wS.J1H8e1R8o3o3z8m6g0y8yG', 'admin');
-- password is: admin123
```

## Run
- With Apache/XAMPP: place this project under the web root and open `http://localhost/Final%20Project/`.
- With PHP built-in server from project root:
```bash
php -S localhost:8000
```
Visit `http://localhost:8000`.

## Features
- Customer: browse/search, product details, cart, checkout, invoices.
- Auth: register, login, logout (password hashing with BCrypt).
- Admin: dashboard, products CRUD, orders, customers.

## Notes
- Images can be stored in `/assets` and referenced by URL.
- Orders reduce product stock during checkout.
- Revenue on dashboard sums orders with status `paid` or `shipped`.

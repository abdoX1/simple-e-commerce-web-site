# Simple PHP/MySQL E-commerce

Quick start:

- Import `init.sql` into your local MySQL (e.g., phpMyAdmin or CLI) to create the `ecommerce` database and sample data.
- Configure database credentials in `config.php` (DB_USER/DB_PASS if needed).
- Place the project in your XAMPP `htdocs` folder (or equivalent) and open `http://localhost/<folder>/`.

Files:

- `index.php`, `product.php`, `cart.php`, `checkout.php`, `login.php`, `register.php`
- `admin/` for product management (`admin/login.php`, `admin/index.php`, `add_product.php`, `edit_product.php`, `delete_product.php`)
- `config.php` contains PDO connection and settings
- `assets/` contains `style.css` and `script.js`

Notes:

- Admin access: open `admin/login.php` and enter the password from `config.php` `ADMIN_PASS`.
- Images are stored as URLs for simplicity.

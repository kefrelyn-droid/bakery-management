# Golden Crust Bakery - setup

## Railway
1. Repo root must contain index.php + Dockerfile (not inside a subfolder).
2. Add a MySQL service; in the web service Variables, reference MYSQLHOST, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE, MYSQLPORT.
3. Run database_setup.sql on that database (empty DB only). Log in as admin / admin123 and change the password.
4. Settings > Networking: generate a domain.

## XAMPP / InfinityFree
Import your bakery_db.sql, then run add_customer_role.sql once. Edit the fallback values at the top of config.php.

## JSON API
- GET  /api/products.php?category=Bread&q=roll
- POST /api/cart.php (product_id, qty, csrf)

Set $DEBUG = true in config.php to see real errors while testing, then set it back to false.

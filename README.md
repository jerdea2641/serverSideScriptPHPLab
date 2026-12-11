
# K9 Training Supply

## Project Overview
K9 Training Supply is a PHP-based web application designed to display dog training products and provide basic shopping cart functionality.

## Features
- Displays available dog training products.
- Allows users to add products to the shopping cart.
- Allows users to update product quantities.
- Allows users to remove products from the cart.
- Calculates subtotal, 5% tax, 10% shipping, and order total.
- Includes a checkout function that clears the shopping cart.

## Technologies Used
- PHP
- MySQL
- HTML
- XAMPP
- phpMyAdmin

## Project Structure
- `config/` – Database connection configuration.
- `controllers/` – Handles application requests and logic.
- `models/` – Handles product and shopping cart data.
- `views/` – Contains the application presentation files.
- `index.php` – Main product catalog page.
- `cart.php` – Shopping cart page.
- `k9_training_supply.sql` – Database structure and sample data.

## Setup
1. Install and start Apache and MySQL using XAMPP.
2. Import `k9_training_supply.sql` into phpMyAdmin.
3. Place the project folder in the XAMPP `htdocs` directory.
4. Verify the database connection settings in `config/db_connect.php`.
5. Open the application in a browser at `http://localhost/k9_training_supply/`.

## Testing
The application was tested for product display, adding products to the cart, updating quantities, removing products, calculating cart totals, and checkout functionality. All six tests passed.

## Architecture
The application uses the Model-View-Controller (MVC) structure to separate database operations, application logic, and presentation.

# OnlineShop

A learning storefront built with HTML, CSS, vanilla JavaScript, PHP, and MySQL. The catalog is loaded from MySQL through a PHP API, and demo orders are saved in the database. The cart stays in the browser's LocalStorage. Customer registration stores a name, email address, and password hash; demo checkout does not collect personal or payment details, and no payment is processed.

## Run the project

1. Open XAMPP and start **Apache** and **MySQL**.
2. Create and seed the database from this folder:

   ```bash
   /Applications/XAMPP/xamppfiles/bin/mysql -u root < database/schema.sql
   ```

   If your MySQL root account has a password, add `-p` after `-u root`; MySQL will prompt for it.

3. Create the staff account table:

   ```bash
   /Applications/XAMPP/xamppfiles/bin/mysql -u root < database/staff_auth.sql
   ```

   This is a separate SQL file so adding staff sign-in does not re-seed or overwrite catalog data.

4. Add the inventory column if it is missing:

   ```bash
   /Applications/XAMPP/xamppfiles/bin/mysql -u root < database/product_inventory.sql
   ```

   The migration checks for the column first, so it is safe to run on a database that already has it.

5. Create the customer account table:

   ```bash
   /Applications/XAMPP/xamppfiles/bin/mysql -u root < database/customer_auth.sql
   ```

6. Link orders to customer accounts while preserving existing guest orders:

   ```bash
   /Applications/XAMPP/xamppfiles/bin/mysql -u root < database/customer_orders.sql
   ```

   The migration is safe to rerun. Orders created before this change stay available as guest orders.

7. Enable demo-order cancellation for existing databases:

   ```bash
   /Applications/XAMPP/xamppfiles/bin/mysql -u root onlineshop < database/order_cancellation.sql
   ```

   On Lolipop, select the OnlineShop database in phpMyAdmin and import `database/order_cancellation.sql`. The migration adds the `cancelled` status and tracks whether an order reserved stock; it does not change existing orders or other tables.

8. Visit `http://localhost/sujip/OnlineShop/` in your browser. Do not open `index.html` directly, because PHP endpoints need Apache.
9. Customers can create an account at `/customer/register.php`; registration signs them in. Existing customers sign in at `/customer/login.php` and view their ID and order history at `/customer/account.php`.
10. Visit `/staff/register.php` to create the first staff account. Registration closes after that account is created. Sign in at `/staff/login.php`, then open the Products tab to manage catalog products.
11. Try searching and filtering products, adding items to the bag, and refreshing to confirm the bag persists. Product quantities cannot exceed stock. A demo checkout saves a non-payment order; signed-in customers can cancel their demo orders from their account page.

Product photos and web fonts load from external services, so an internet connection is needed for those assets. PHP and MySQL run locally through XAMPP.

## Project map

```text
OnlineShop/
├── index.html              # Storefront page
├── style.css               # Responsive design
├── script.js               # Search, cart, API loading, and demo checkout
├── api/
│   ├── bootstrap.php       # Shared JSON response and PDO database connection
│   ├── products.php        # Reads products from MySQL
│   ├── customer-session.php # Exposes session state and a CSRF token to the storefront
│   └── orders.php          # Validates and saves demo orders
├── staff/
│   ├── auth.php            # Session, CSRF, and staff access helpers
│   ├── register.php        # Creates the first staff account
│   ├── login.php           # Verifies a staff password
│   ├── dashboard.php       # Protected store overview
│   ├── orders.php          # Searchable staff order history
│   ├── product_list.php    # Searchable catalog management
│   ├── product_add.php     # Validates and creates a product
│   ├── product_disp.php    # Shows a product record
│   ├── product_edit.php    # Validates and updates a product
│   ├── product_delete.php  # Confirms and deletes a product
│   ├── admin_layout.php    # Shared staff navigation and page layout
│   ├── product_helpers.php # Product validation and safe image uploads
│   └── logout.php          # Ends the staff session
├── customer/
│   ├── auth.php            # Customer session and CSRF helpers
│   ├── register.php        # Creates a customer account
│   ├── login.php           # Verifies customer credentials
│   ├── account.php         # Shows customer details and order history
│   └── logout.php          # Ends the customer session
├── database/
│   ├── schema.sql          # Creates tables and inserts the demo catalog
│   ├── staff_auth.sql      # Creates the staff account table
│   ├── product_inventory.sql # Adds stock to existing catalogs
│   ├── customer_auth.sql   # Creates the customer account table
│   └── customer_orders.sql # Links future orders to customer accounts
├── assets/
│   ├── css/                # Storefront and staff styles
│   ├── js/                 # Existing scripts retained
│   └── uploads/products/   # Generated product image uploads
└── README.md               # Setup and learning guide
```

## How the main pieces work

- **HTML (`index.html`)** describes the page regions: header, product sections, footer, dialogs, and buttons. Labels and dialog roles help assistive technologies understand the controls.
- **CSS (`style.css`)** controls the storefront layout, colors, responsive behavior, and motion preferences.
- **JavaScript (`script.js`)** loads product JSON from `api/products.php`, renders the catalog, and keeps the shopping bag in LocalStorage.
- **PHP (`api/bootstrap.php`)** opens a PDO connection to MySQL and provides shared JSON response helpers. Requests from loopback addresses use the local XAMPP defaults (`127.0.0.1`, database `onlineshop`, user `root`, empty password); requests from hosted visitors use the private config or host environment settings. Override either setup with `SHOP_DB_HOST`, `SHOP_DB_NAME`, `SHOP_DB_USER`, and `SHOP_DB_PASSWORD` environment variables.
- **Hosting database settings:** on a host without PHP environment-variable settings, create `api/config.local.php` on the server only. It must return an array with `host`, `name`, `user`, and `password` values. That file is ignored by Git and direct web requests to it are denied by `api/.htaccess`. Never add real database credentials to GitHub.
- **Products API (`api/products.php`)** returns the catalog from MySQL. **Orders API (`api/orders.php`)** validates a same-origin CSRF token, item IDs, and quantities, calculates prices on the server, and stores an order and its item snapshots inside a database transaction. If a customer is signed in, the order is linked to their account.
- **Inventory** is stored on each product. The staff forms validate stock counts, the storefront caps cart quantities, and demo checkout locks the selected product rows and reduces stock in its order transaction.
- **Demo checkout and cancellation** store demo orders without payment details or processing payments. Signed-in customers can cancel their own orders; cancellation updates the order status and restores reserved inventory once. It does not issue refunds.
- **Staff tools** store usernames and `password_hash()` output in MySQL. The first account is created through `/staff/register.php`; later public registration is closed. Staff sessions use regenerated session IDs and HTTP-only cookies. The protected `/staff/orders.php` page lists, searches, and filters demo orders. Product changes and sign-out require CSRF tokens. Product images accept JPEG, PNG, or WebP uploads under 5 MB, are assigned generated filenames, or can use HTTP(S) image URLs.
- **Customer accounts** are separate from staff accounts. Customers register with a name, email, and password; their email is unique and the password is stored as a hash. Registration and login use CSRF-protected forms and separate customer sessions. The account page lists the signed-in customer's demo orders.

## Learning ideas

1. Change a product's name or price in the `INSERT INTO products` section of `database/schema.sql`, then re-run the seed SQL.
2. Read `api/products.php` to see how PHP turns MySQL rows into JSON.
3. Find `renderProducts()` in `script.js` to see how JavaScript turns the API data into HTML cards.
4. Find `api/orders.php` to see server-side validation, total calculation, and a database transaction.
5. Change `FREE_SHIPPING_THRESHOLD` in `script.js` and test the progress indicator in the bag.
6. Read `staff/auth.php` and `staff/login.php` to follow how PHP sessions and `password_verify()` protect staff routes.
7. Read `staff/product_helpers.php` to see server-side validation, escaping, and image upload checks used by product forms.
8. Read `customer/register.php` and `customer/login.php` to compare customer authentication with the separate staff sign-in.

## Later PHP/MySQL backend

This project is a local learning backend, not a production-ready shop. GitHub Pages cannot execute PHP or host MySQL; use XAMPP locally or choose a PHP-capable web host for deployment. Staff sign-in protects the catalog-management pages, but not the public catalog or demo-order APIs. Before accepting real orders, add production-grade authorization and operational safeguards, secure database credentials, HTTPS, privacy and retention policies, and a trusted payment provider. Do not use the demo order endpoint for real payments.
# OnlineShop
# OnlineShop

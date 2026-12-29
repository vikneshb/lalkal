# LOGAN Herbals — PHP 8 + MySQL e-commerce V1

A responsive, single-seller herbal & organic e-commerce storefront for India.

## Requirements
- PHP 8.1+ (PDO, pdo_mysql, mbstring, fileinfo recommended)
- MySQL 8.0+ or MariaDB 10.5+
- Apache with mod_rewrite (or PHP built-in server for local testing)

## Quick setup (XAMPP)
1. Copy `loganx_store` into `htdocs`.
2. Create a MySQL database named `loganx_store`.
3. Import `database/schema.sql` using phpMyAdmin.
4. Edit `config/config.php` with your database credentials and `BASE_URL`.
   Example: `http://localhost/loganx_store`
5. Visit `http://localhost/loganx_store/`.
6. Create the first admin using the one-time CLI command below:
   `php scripts/create_admin.php admin@example.com "ChangeThisPassword!"`
7. Sign in at `/admin/login.php`. Change the password after first login.

## Local quick run
From the project folder:
`php -S localhost:8000`
Then open `http://localhost:8000`.

For the built-in server, configure `BASE_URL` as `http://localhost:8000`.

## Included demo data
The schema seeds four categories and eight sample products. Replace sample products, images and prices before launch.

## Important production checklist
- Use HTTPS.
- Set a long random `APP_KEY` in config and keep config out of public source control.
- Use a dedicated MySQL user with only required privileges.
- Set `display_errors=Off`, enable PHP error logging.
- Configure backups and test restores.
- Configure SMTP before enabling transactional email.
- Add a verified Razorpay account and implement server-side order creation + webhook signature verification before accepting live payments. V1 checkout uses Cash on Delivery / manual payment status; it does not pretend online payment is enabled.
- Add a shipping provider account and implement its API credentials/webhooks before live fulfilment.
- Restrict `/scripts` from web access (the included `.htaccess` does this).
- Review tax, consumer-protection, privacy, returns and invoicing obligations for your business.

## Folder map
- `index.php`, `shop.php`, `product.php`, `cart.php`, `checkout.php` — storefront
- `auth/` — customer login/register/logout
- `account/` — order history
- `admin/` — admin dashboard and CRUD
- `includes/` — shared layout, auth and helpers
- `config/` — app and database config
- `database/schema.sql` — schema and sample catalogue
- `assets/` — CSS and JS
- `uploads/products/` — product image destination (write permission required)
- `scripts/create_admin.php` — CLI-only first admin setup

## V1 boundaries
This is a working starter foundation, not a production-certified marketplace. It is single-vendor. It does not include live Razorpay capture, automated courier booking, GST e-invoicing, SMS OTP or multi-warehouse allocation yet.

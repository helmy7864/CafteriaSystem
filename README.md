# ZC Cafeteria System

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB%20%2F%20MySQL-003545?logo=mariadb&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

A point-of-sale and inventory system for the Zewail City cafeteria (2021 university project). Staff log in by role to sell products, receive stock, edit prices and review the cash flow. Product names are stored in both Arabic and English.

## Features

| Role | Account type | What they can do |
|---|---|---|
| Manager (Mrs Sara) | 1 | Dashboard, confirm cash hand-over |
| Manager (Mrs Marwa) | 2 | Dashboard, confirm cash hand-over |
| Inventory (Mr Sherief) | 3 | Add products, receive stock, edit items and prices |
| Seller | 4 | Sell by barcode, close orders, hand over cash |

Business logic lives in MySQL stored procedures (orders, inventory, returns, stock levels).

## Security

- All queries use **prepared statements** (`call_procedure()` / `run_query()` in `src/ConnectDB_ZC_Cafe.php`), so form input can't inject SQL.
- Passwords are stored as **bcrypt hashes** (`password_hash` / `password_verify`). An old database with plain-text passwords is upgraded automatically: each password is re-hashed on that user's next login.
- Login uses `POST` (the password never appears in the URL) and starts a fresh session id.
- Every staff page checks for a logged-in session.
- Database values are HTML-escaped before display.
- Database credentials come from `src/config.php` or environment variables, never from the code.

## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) (or any PHP 8 + MySQL/MariaDB stack).
2. Create the database by importing `database/zc_cafetria.sql` in phpMyAdmin, or:
   ```bash
   mysql -u root -p < database/zc_cafetria.sql
   ```
3. Create a dedicated database user rather than using `root`:
   ```sql
   CREATE USER 'cafeteria_app'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
   GRANT SELECT, INSERT, UPDATE, EXECUTE ON zc_cafetria.* TO 'cafeteria_app'@'localhost';
   ```
4. Copy `src/config.example.php` to `src/config.php` and fill in those credentials (or set `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`).
5. Put the `src/` folder under your web root (e.g. `htdocs/cafeteria`) and open `http://localhost/cafeteria/Index.php`.

Demo accounts (change them after the first login):

| Email | Password |
|---|---|
| Sara@zewailcity.edu.eg | sara1234 |
| Marwa@zewailcity.edu.eg | marwa1234 |
| Sherief@zewailcity.edu.eg | sherief1234 |
| Essam@zewailcity.edu.eg | Essam1234 |

## Project structure

```text
database/zc_cafetria.sql     schema, stored procedures and demo data
src/
  Index.php                  login page
  ConnectDB_ZC_Cafe.php      database layer (prepared statements)
  config.example.php         database settings template
  PHPF/                      form handlers: login, logout, add product, confirmation code
  Inventory/                 inventory pages (add, edit, receive stock)
  Seller/                    selling and cash hand-over pages
  MrsSara/ MrsMarwa/         manager dashboards
  JS/  images/               front-end scripts and icons
```

## Known limitations

This is a course project and some screens are still prototypes:

- `EditItems2.php` shows sample values and doesn't save yet.
- The `CheckConfCode` procedure used for cash hand-over isn't in the SQL dump yet.
- `delivered.php` doesn't record the hand-over yet.

## License

[MIT](LICENSE) © 2021 Mohamed Helmy ElMalkh

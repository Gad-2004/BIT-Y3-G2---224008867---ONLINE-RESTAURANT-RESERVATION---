System Demonstration Video
https://drive.google.com/file/d/1DyTX8yCX4hP8s5mHE72Fsq6vUusqMKim/view?usp=sharing

# Online Restaurant Reservation System

// 1. Project Title

**Online Restaurant Reservation System (FoodReserve)**

Individual BIT Year 3 Web Programming project.

// 2. Project Overview

FoodReserve is a PHP and MySQL web application for discovering restaurants and requesting table reservations. Customers can create an account, sign in, browse restaurants and available tables, and manage their own reservation requests. Authorized users with management roles can manage restaurant and table records.

The application uses a simple MVC-style structure: models perform database work, controllers handle requests, and views render pages.

// 3. Main Objectives

- Provide a website to browse restaurants and their available tables.
- Let customers submit and manage restaurant reservation requests.
- Provide authorized staff with restaurant and table management tools.
- Store application records in MySQL through PDO.
- Demonstrate PHP, JavaScript Fetch, JSON, and MVC-style organization.

// 4. System Features

- Customer registration and login.
- Restaurant listing with name/location search and a location filter.
- Database-backed asynchronous restaurant search using Fetch and a JSON API.
- Available table details, including table number and capacity.
- Reservation creation for signed-in customers.
- A customer dashboard showing the customer's reservations, with edit and delete forms.
- A manager dashboard with overview counts and restaurant/table create, edit, and delete forms.
- Reservation status update handling for authorized management roles exists in the controller. The current dashboard view does not display a manager reservation list or status update form.
- Public registration creates customer accounts only. Manager, staff, and admin accounts must already be authorized in the database; there is no public role-selection or account-provisioning interface.

// 5. Technologies Used

- PHP with PDO for server-side application logic and database access.
- MySQL or MariaDB for persistent data.
- HTML for page structure and forms.
- CSS in `css/style.css` for page styling.
- Vanilla JavaScript for modal interactions, browser-side behavior, and Fetch requests.
- JSON for restaurant search API responses.
- XAMPP for a local Apache and MySQL/MariaDB development environment.

// 6. Project Folder Structure

```text
online-restaurant-reservation-v3c/
├── api/
│   └── restaurants.php                 Restaurant search API entry point
├── app/
│   ├── controllers/
│   │   ├── AuthController.php          Registration, login, and logout handling
│   │   ├── PageController.php          Loads page data and selects views
│   │   ├── ReservationController.php   Reservation request handling
│   │   ├── RestaurantApiController.php JSON restaurant search handling
│   │   ├── RestaurantController.php    Restaurant management handling
│   │   └── TableController.php         Table management handling
│   ├── models/
│   │   ├── ReservationModel.php        Reservation database operations
│   │   ├── RestaurantModel.php         Restaurant database operations and search
│   │   ├── TableModel.php              Table database operations
│   │   └── UserModel.php               User creation and authentication queries
│   └── views/
│       ├── auth/login.php              Login and registration forms
│       ├── layouts/about.php           About page
│       ├── reservations/dashboard.php  Customer dashboard and manager tools
│       └── restaurants/index.php       Restaurant list, search, and booking form
├── config/
│   └── db_connection.php               Shared PDO connection configuration
├── css/
│   └── style.css                       Application styles
├── database/
│   └── setup.sql                       Role-column update and sample listings/tables
├── includes/
│   ├── auth_session.php                Sessions, CSRF helpers, and access checks
│   ├── footer.php                      Shared page footer
│   ├── header.php                      Shared navigation and page header
│   ├── paths.php                       Application URL paths
│   └── queries.php                     Procedural database helper functions
├── JS/
│   ├── app.js                          Restaurant filters and other page behavior
│   ├── modal.js                        Registration and reservation modal behavior
│   ├── restaurants.js                  Static restaurant data module
│   └── restaurants-ui.js               UI module for static restaurant data
├── public/
│   ├── about.php                       About page entry point
│   ├── dashboard.php                   Dashboard entry point
│   └── restaurants.php                 Restaurant page entry point
├── index.php                           Login page entry point
├── logout.php                          Logout request entry point
├── process-management.php              Routes restaurant/table management forms
├── process-registration.php            Registration request entry point
└── process-reservation.php             Reservation request entry point
```

The current restaurant page loads `JS/app.js` and `JS/modal.js`. The separate `restaurants.js` and `restaurants-ui.js` files contain a static-data UI and are not the database-backed restaurant list used by `public/restaurants.php`.

// 7. Database Description

The configured database name is **`foodreserve_db`**. `config/db_connection.php` uses PDO and reads `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables. If they are not set, the configured local defaults include host `127.0.0.1`, database `foodreserve_db`, and user `root`. This README does not contain a database password.

The models and queries use these application tables and columns:
 Table Columns used by the application |
|---|---|
| `users` | `user_id`, `username`, `email`, `password_hash`, `role` |
| `restaurants` | `restaurant_id`, `name`, `location`, `phone` |
| `tables` | `table_id`, `restaurant_id`, `table_number`, `capacity`, `status` |
| `reservations` | `reservation_id`, `user_id`, `table_id`, `customer_name`, `customer_phone`, `reservation_time`, `party_size`, `status` |

The application expects table relationships through `tables.restaurant_id`, `reservations.user_id`, and `reservations.table_id`. The full original DDL and foreign-key definitions are not included in this repository, so this table description is based on columns used in the PHP code.

Application role values include `customer`, `manager`, `staff`, and `admin`. Table statuses include `available`, `occupied`, and `reserved`. Reservation statuses include `pending`, `confirmed`, `cancelled`, and `completed`.

 //8. Database Setup Instructions

Important: This project does not contain `schema.sql` or `seed.sql`. The only SQL file is `database/setup.sql`. It is not a complete database schema: it assumes the application tables already exist, alters the `users.role` column, and inserts sample restaurants and tables when they are missing.

For an existing database that already has the expected tables:

1. Start MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
3. Select the existing `foodreserve_db` database.
4. Import or run `database/setup.sql` once. The script does not create the database or the initial tables.

For a fresh installation, obtain the original schema SQL or a database export from the project owner/lecturer and import it into a database named `foodreserve_db` before running `database/setup.sql`. That required initial schema/export is missing from this project folder; the contents of the missing schema are not reproduced here.

The setup script adds sample restaurant and table records. It does not create sample customer or manager accounts.

// 9. Installation and Configuration

1. Place the project folder at `C:\xampp\htdocs\online-restaurant-reservation-v3c`.
2. Make sure PHP has the PDO MySQL driver enabled in the XAMPP PHP installation.
3. Ensure MySQL/MariaDB has the `foodreserve_db` database and the four expected application tables.
4. If your local database connection differs from the defaults, configure the `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables for Apache/PHP, then restart Apache. Do not put database passwords in this README or commit them to source control.
5. Apply `database/setup.sql` only after the original tables exist.

// 10. How to Run the Project Using XAMPP

1. Open the XAMPP Control Panel.
2. Start **Apache** and **MySQL**.
3. Open the application at:

   `http://localhost/online-restaurant-reservation-v3c/`

4. The root page displays the login and registration interface. Other available pages include:

   - `http://localhost/online-restaurant-reservation-v3c/public/restaurants.php`
   - `http://localhost/online-restaurant-reservation-v3c/public/about.php`
   - `http://localhost/online-restaurant-reservation-v3c/public/dashboard.php` (requires login)

// 11. How Customers Use the System

1. Open the home page and choose **Create an account**.
2. Register with a username, email address, and password. Public registrations receive the `customer` role.
3. Sign in with the registered email and password.
4. Open **Restaurants**, search by restaurant name or location, and use the location filter if needed.
5. Expand a restaurant to view its available tables. A customer can choose **Reserve** and submit the booking details.
6. Open the dashboard to view the customer's reservations. The dashboard provides reservation edit and delete forms.

// 12. How Managers Use the System

Managers, staff, and admins must sign in with an account that has already been assigned an authorized role. Public registration cannot create these roles, and the project does not provide a role-provisioning screen.

The management dashboard provides forms to add, edit, and delete restaurants and tables. It also displays reservation totals and pending-reservation counts. The backend has a role-protected reservation status update action, but the current dashboard view does not include a reservation list or form for that action.

// 13. Security Features

- PHP views use `htmlspecialchars()` when outputting user and database values.
- Forms include session-based CSRF tokens, and POST handlers verify them.
- Registration and reservation input is checked on the server.
- Passwords are stored with `password_hash()` and checked with `password_verify()`.
- Session cookies use `HttpOnly` and `SameSite=Lax`; session IDs are regenerated after login.
- Restaurant and table management endpoints check for an authorized role.
- Reservation create, update, cancel, and delete handling is restricted to customers; reservation records are scoped to the owning user.
- Database operations use PDO. User-provided values are passed to prepared statements.
- Public registration assigns only the `customer` role.

// 14. Fetch/AJAX and JSON API

Restaurant search is implemented without reloading the page. `JS/app.js` sends a debounced Fetch GET request to `api/restaurants.php`, passing the search term as `q` and the optional location filter as `location`.

The API controller validates the query values, calls `RestaurantModel::search()` using a PDO prepared statement, and returns JSON with an `application/json` content type. JavaScript parses the JSON and shows or hides the existing restaurant cards. The page displays a no-results message when nothing matches and a friendly message if the request fails.

Example API URL:

```text
http://localhost/online-restaurant-reservation-v3c/api/restaurants.php?q=Kigali
```

// 15. Testing Instructions

These are manual checks to perform after the database has been prepared:

1. Open the home page and register a customer account.
2. Sign in and verify that the dashboard opens.
3. Open the restaurant page and confirm restaurants and available tables appear.
4. Search for a restaurant name or location. Confirm results change without a full page reload.
5. Open the example API URL above and confirm it returns JSON.
6. As a customer, submit a reservation and confirm it appears on the customer dashboard. Try editing or deleting it.
7. Sign in with an existing authorized manager account and confirm restaurant/table management tools are available.
8. If PHP is available at `C:\xampp\php\php.exe`, check syntax for a PHP file from PowerShell with:

   ```powershell
   C:\xampp\php\php.exe -l app\controllers\AuthController.php
   ```

Database-backed tests require MySQL to be running and the initial schema to have been imported.

// 16. Troubleshooting

- **“Restaurant information is temporarily unavailable.”** Check that MySQL is running, `foodreserve_db` exists, its credentials match the PHP environment/configuration, and the expected tables exist. See the Apache error log for connection or query details.
- **API search returns an error.** Confirm the API URL is reachable and MySQL is running. The endpoint is `api/restaurants.php`; inspect the browser developer console and network panel for the response status.
- **Registration fails.** Check that the `users` table exists with the expected columns, the database connection works, the CSRF token came from the current page/session, and the email is not already registered.
- **Dashboard redirects to login.** The dashboard requires a signed-in account.
- **Management tools are unavailable.** The account must already have an authorized role such as `manager`, `staff`, or `admin`. Public registration creates customers only.
- **Tables or restaurants are empty.** Confirm that database records exist. `database/setup.sql` can add sample restaurants and tables only after the schema has been installed.
- **Fresh setup cannot create tables.** The project does not include `schema.sql` or a complete database export. Obtain the original schema before attempting a fresh database setup.

// 17. Conclusion

FoodReserve demonstrates an MVC-style PHP application with MySQL persistence, customer reservations, restaurant/table management, and a Fetch-based restaurant search API. To reproduce the system on a new computer, the original database schema/export is required in addition to the files currently included in this project.



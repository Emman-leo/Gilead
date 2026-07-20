# Gilead Pharmacy

A PHP and MySQL web-based pharmacy management system for managing medicines, suppliers, categories, users, and sales. The project combines a relational database design with a responsive web interface for day-to-day pharmacy operations.

## What has been implemented

### Database layer
- MySQL database connection setup in db.php
- SQL schema and sample data in gilead_pharmacy.sql
- Tables for:
  - Category
  - Supplier
  - Medicine
  - Customer
  - Staff
  - Users
  - Sales
  - SaleItems

### Web application features
- User authentication with login and signup pages
- Session-based access control for protected pages
- Inventory dashboard with summary statistics
- Search and category filtering for medicines
- Add new medicines with validation
- Record sales and update stock automatically
- Manage suppliers and categories
- Responsive modern interface styled with CSS

## Project structure

- index.php - Inventory dashboard and stock overview
- add_medicine.php - Form to add new medicines
- sales.php - Record sales and view recent transactions
- suppliers.php - Manage supplier records
- categories.php - Manage category records
- login.php - User login page
- signup.php - New user registration page
- logout.php - End the current session
- auth.php - Session and login helpers
- layout.php - Shared page header and footer
- db.php - Database connection configuration
- style.css - Application styling
- gilead_pharmacy.sql - Database schema and sample data
- ASSIGNMENT_REPORT.md - Assignment documentation

## Database setup

1. Start your MySQL server (for example through XAMPP, WAMP, or a local MySQL installation).
2. Create a database named gilead, or use a different name and update the connection settings.
3. Import the SQL script from gilead_pharmacy.sql into the database.
4. Confirm the connection settings in db.php or set environment variables:
   - DB_HOST
   - DB_USER
   - DB_PASS
   - DB_NAME
   - DB_PORT

The default settings in db.php are:
- Host: localhost
- User: root
- Password: empty
- Database: gilead
- Port: 3307

## Running the application

1. Place the project in your local web server directory (for example htdocs for XAMPP).
2. Start Apache and MySQL.
3. Open the project in your browser, for example:
   - http://localhost/Gilead/
4. Create an account using the signup page, then log in.

## Current capabilities

- View total medicines, stock quantity, low-stock items, and expiring products
- Search inventory by medicine name, batch number, or supplier
- Add and manage supplier information
- Add and manage medicine categories
- Record customer sales while reducing stock automatically
- Protect pages with login authentication

## Notes

- Session files are stored in the sessions folder.
- The application uses prepared statements for database operations where applicable.
- The design is responsive and works well on desktop and mobile screens.

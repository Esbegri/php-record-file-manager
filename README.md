# Secure Record & File Management System

A robust backend architecture built with PHP and MySQL for handling structured data records and secure file uploads.

## 📌 What It Does (Business Value)
This system provides a reliable foundation for custom web applications, admin panels, or internal business tools. It ensures that user data and uploaded files are processed, stored, and managed securely, saving development time for business-critical applications.
*   **Secure Uploads:** Validates and handles user files safely.
*   **Data Management:** Full CRUD (Create, Read, Update, Delete) capabilities.
*   **Scalable:** Easy to adapt for various administrative dashboards.

## ⚙️ Under the Hood (Technical Architecture)
*   **Database Layer:** Implements PDO for secure, SQL-injection-proof database interactions.
*   **Architecture:** Modular backend structure ensuring maintainability and clean code separation.
*   **Integration:** Designed to easily connect with front-end interfaces or external APIs.

## 🚀 Setup (XAMPP)
1. Copy the project into `C:\xampp\htdocs\record` and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Import `schema.sql` in phpMyAdmin. It creates the `belge` database.
3. Create your local config:
   ```powershell
   Copy-Item config\config.example.php config\config.php
   ```
   Then set `dbname`, `username` and `password` (XAMPP default: `root` with an empty password). `config/config.php` is git-ignored.
4. Create an admin user. Generate a hash with
   `php -r "echo password_hash('YourPassword', PASSWORD_DEFAULT);"`
   and insert it:
   ```sql
   INSERT INTO users (username, password_hash, role) VALUES ('admin', '<HASH>', '1');
   ```
   Role `1` is admin, `0` is a standard user.
5. Open `http://localhost/record/login_form.php`.

## 🔐 Security
*   Passwords are stored with `password_hash()` and the session ID is regenerated on login.
*   Every POST form, including login, carries a CSRF token that the handler verifies.
*   Admin-only actions (create, delete, advanced search) are enforced on the server, not only hidden in the UI.
*   Uploaded files live outside public links and are served through `file.php` after an authorization check.
*   Records are soft-deleted and every update and deletion is written to an audit log.

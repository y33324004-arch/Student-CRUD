# Student Management System (CRUD)

Al-Aqsa University — Web Development 1

A PHP & MySQL (PDO) CRUD web application for managing student records with a dark theme (`#0f0f1a` background, `#ce93d8` accent), pagination (10 per page), flash messages, input validation, prepared statements, and search.

## Project Structure

- `db.php` — PDO database connection (configured on port `3307`), session start, and flash/validation helpers.
- `index.php` — Student list with pagination, flash alerts, search bar, and Edit/Delete actions.
- `add.php` — Add new student form with validation and prepared `INSERT`.
- `edit.php` — Pre-filled edit form with prepared `UPDATE`.
- `delete.php` — Confirmation page before deleting with prepared `DELETE` via `POST`.
- `search.php` — Search students by name, email, or major using prepared statements and pagination.
- `style.css` — Dark theme styling.
- `database.sql` — Database schema and 12 sample student records.

## Setup (XAMPP)

1. Copy or keep the `student.crud` folder inside `C:\xampp\htdocs\student.crud`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel (MySQL is configured on port `3307`; update `db.php` and `phpMyAdmin/config.inc.php` if your port differs).
3. Open `http://localhost/phpmyadmin`, run `database.sql` in the **SQL** tab to create `student_management` and seed the 12 sample records.
4. Open `http://localhost/student.crud/index.php` in your browser.

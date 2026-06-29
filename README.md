# Student Management System

This is a PHP + MySQL student management system built with PDO.

## Files

- `db.php` — PDO database connection, schema setup, flash messages, and CSRF helpers.
- `index.php` — List students with pagination (10 per page).
- `add.php` — Add a new student with validation and prepared statements.
- `edit.php` — Edit an existing student record.
- `delete.php` — Delete a student with confirmation.
- `search.php` — Search students by name, email, or major.
- `styles.css` — Dark theme styling for all pages.

## Setup

1. Start Apache and MySQL using XAMPP.
2. Open the browser and go to:
   - `http://127.0.0.1/my_projects/Week11/index.php`
3. The database and sample student data are created automatically by `db.php`.

## Notes

- Uses PDO with prepared statements to prevent SQL injection.
- Uses `htmlspecialchars()` to prevent XSS when rendering output.
- Includes basic CSRF protection via tokens in forms.

## Usage

- Add students from `add.php`.
- Edit students from the edit link on the list.
- Delete students from the delete link with confirmation.
- Search students from `search.php`.

## Recommended URL

Use the URL below to access the app once XAMPP is running:

`http://127.0.0.1/my_projects/Week11/index.php`

# Student Management System

A small PHP and MySQL application for maintaining a student directory. The list shows the newest records first, ten per page. Search matches part of a name, email address or major.

## Run locally

Use PHP with PDO MySQL enabled and a local MySQL server. XAMPP users can start MySQL from the control panel and use the bundled PHP executable.

1. Clone the repository and enter its directory.
   ```bash
   git clone https://github.com/lamabarhoom/student-management.git
   cd student-management
   ```
2. Review the connection settings in [db.php](db.php). Use a disposable local database and an account allowed to create the `student_management` database and its tables. Keep local credentials out of commits.
3. From the repository root, start the PHP development server.
   ```bash
   php -S 127.0.0.1:8000
   ```
4. Open [the student list](http://127.0.0.1:8000/index.php). The first request initializes the database and sample rows. Stop the server with Ctrl+C.

**Sample data:** The setup code checks the student count on each request. Deleting the last record causes the next request to restore the examples. Use fictional data and keep this learning project local.

## How a record is saved

[Add](add.php) and [edit](edit.php) validate the session's CSRF token, trim the fields, require a name and major, and check the email format. Phone is optional. When editing, the duplicate-email check excludes the current student so a change of major can keep the same email.

The handlers use PDO prepared statements. A unique database constraint also enforces one record per email address. After a successful addition, the handler stores a one-time message in the session and redirects to [the list](index.php).

[Search](search.php) reads the `q` parameter and performs a partial match across three columns. [Delete](delete.php) displays a confirmation page before accepting a POST with a valid CSRF token.

## Manual checks

| Action | Expected result |
| --- | --- |
| Add Alex Example with `alex@example.test` and a major. | The new row appears on the first page. |
| Add another student with the same email. | The form reports that the email already exists. |
| Edit Alex's major to Robotics without changing the email. | The update succeeds. |
| Open [the Robotics search](http://127.0.0.1:8000/search.php?q=Robotics). | Alex appears in the results. |
| Open the delete page, then return without confirming. | Alex remains in the list. |
| Confirm deletion and search for the email. | The example record is gone. |

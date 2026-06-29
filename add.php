<?php
require_once __DIR__ . '/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $major = trim($_POST['major'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }
        if ($major === '') {
            $errors[] = 'Major is required.';
        }

        if (!$errors) {
            $stmt = $pdo->prepare('SELECT id FROM students WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'Email already exists.';
            }
        }

        if (!$errors) {
            $stmt = $pdo->prepare('INSERT INTO students (name, email, major, phone) VALUES (:name, :email, :major, :phone)');
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':major' => $major,
                ':phone' => $phone,
            ]);

            set_flash('success', 'Student added successfully.');
            redirect('index.php');
        }
    }
}

$token = ensure_csrf_token();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <div>
                <h1>Add Student</h1>
                <p>Create a new student record</p>
            </div>
            <div class="actions">
                <a class="btn secondary" href="index.php">Back to List</a>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <?php if ($errors): ?>
                <div class="alert error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="add.php">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                <label>
                    Name
                    <input type="text" name="name" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" required>
                </label>
                <label>
                    Major
                    <input type="text" name="major" required>
                </label>
                <label>
                    Phone
                    <input type="text" name="phone">
                </label>
                <div class="form-actions">
                    <button type="submit">Save Student</button>
                    <a class="btn secondary" href="index.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

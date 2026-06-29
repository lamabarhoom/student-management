<?php
require_once __DIR__ . '/db.php';

$id = (int) ($_GET['id'] ?? 0);
$errors = [];

$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', 'Student not found.');
    redirect('index.php');
}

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
            $stmt = $pdo->prepare('SELECT id FROM students WHERE email = ? AND id != ?');
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                $errors[] = 'Email already exists.';
            }
        }

        if (!$errors) {
            $stmt = $pdo->prepare('UPDATE students SET name = :name, email = :email, major = :major, phone = :phone WHERE id = :id');
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':major' => $major,
                ':phone' => $phone,
                ':id' => $id,
            ]);

            set_flash('success', 'Student updated successfully.');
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
    <title>Edit Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <div>
                <h1>Edit Student</h1>
                <p>Update student information</p>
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

            <form method="POST" action="edit.php?id=<?= $id ?>">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                <label>
                    Name
                    <input type="text" name="name" value="<?= e($student['name']) ?>" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" value="<?= e($student['email']) ?>" required>
                </label>
                <label>
                    Major
                    <input type="text" name="major" value="<?= e($student['major']) ?>" required>
                </label>
                <label>
                    Phone
                    <input type="text" name="phone" value="<?= e($student['phone']) ?>">
                </label>
                <div class="form-actions">
                    <button type="submit">Update Student</button>
                    <a class="btn secondary" href="index.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

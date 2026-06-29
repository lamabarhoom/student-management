<?php
require_once __DIR__ . '/db.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', 'Student not found.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid CSRF token.');
        redirect('delete.php?id=' . $id);
    }

    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$id]);

    set_flash('success', 'Student deleted successfully.');
    redirect('index.php');
}

$token = ensure_csrf_token();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <div>
                <h1>Delete Student</h1>
                <p>Confirm student removal</p>
            </div>
            <div class="actions">
                <a class="btn secondary" href="index.php">Back to List</a>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <p>Are you sure you want to delete <strong><?= e($student['name']) ?></strong>?</p>
            <form method="POST" action="delete.php?id=<?= $id ?>">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                <div class="form-actions">
                    <button type="submit">Yes, Delete</button>
                    <a class="btn secondary" href="index.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

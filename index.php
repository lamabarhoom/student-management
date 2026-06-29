<?php
require_once __DIR__ . '/db.php';

$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));

$totalStmt = $pdo->query('SELECT COUNT(*) FROM students');
$totalStudents = (int) $totalStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalStudents / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare('SELECT * FROM students ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll();

$flash = get_flash();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <div>
                <h1>Student Management System</h1>
                <p>CRUD with PHP, PDO, and MySQL</p>
            </div>
            <div class="actions">
                <a class="btn" href="add.php">Add Student</a>
                <a class="btn secondary" href="search.php">Search</a>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <h2>All Students</h2>
            <p>Total students: <?= $totalStudents ?></p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Major</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= (int) $student['id'] ?></td>
                                    <td><?= e($student['name']) ?></td>
                                    <td><?= e($student['email']) ?></td>
                                    <td><?= e($student['major']) ?></td>
                                    <td><?= e($student['phone']) ?></td>
                                    <td class="actions">
                                        <a class="action-link" href="edit.php?id=<?= (int) $student['id'] ?>">Edit</a>
                                        <a class="action-link" href="delete.php?id=<?= (int) $student['id'] ?>">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No students found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>">Next</a>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>

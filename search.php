<?php
require_once __DIR__ . '/db.php';

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '') {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE name LIKE :query OR email LIKE :query OR major LIKE :query ORDER BY created_at DESC');
    $stmt->execute([':query' => '%' . $query . '%']);
    $results = $stmt->fetchAll();
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <div>
                <h1>Search Students</h1>
                <p>Search by name, email, or major</p>
            </div>
            <div class="actions">
                <a class="btn secondary" href="index.php">Back to List</a>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <form method="GET" action="search.php">
                <label>
                    Search
                    <input type="text" name="q" value="<?= e($query) ?>" placeholder="Enter keyword">
                </label>
                <div class="form-actions">
                    <button type="submit">Search</button>
                    <a class="btn secondary" href="search.php">Clear</a>
                </div>
            </form>

            <?php if ($query !== ''): ?>
                <p>Found <?= count($results) ?> result(s).</p>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Major</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($results): ?>
                                <?php foreach ($results as $student): ?>
                                    <tr>
                                        <td><?= (int) $student['id'] ?></td>
                                        <td><?= e($student['name']) ?></td>
                                        <td><?= e($student['email']) ?></td>
                                        <td><?= e($student['major']) ?></td>
                                        <td><?= e($student['phone']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No matching students found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

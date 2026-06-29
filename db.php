<?php
session_start();

$host = 'localhost';
$dbname = 'student_management';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO("mysql:host=$host;charset=$charset", $username, $password, $options);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=$charset", $username, $password, $options);

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            major VARCHAR(100) NOT NULL,
            phone VARCHAR(20) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $count = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    if ((int) $count === 0) {
        $pdo->exec(
            "INSERT INTO students (name, email, major, phone) VALUES
            ('Ali Ahmad', 'ali@example.com', 'Computer Science', '0599000001'),
            ('Sara Khaled', 'sara@example.com', 'Business Administration', '0599000002'),
            ('Omar Nasser', 'omar@example.com', 'Engineering', '0599000003'),
            ('Mona Saleh', 'mona@example.com', 'Information Technology', '0599000004'),
            ('Hassan Younis', 'hassan@example.com', 'Law', '0599000005')"
        );
    }
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $path): void
{
    header("Location: $path");
    exit;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function ensure_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validate_csrf_token(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

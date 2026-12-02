<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

authRequireLogin();

try {
    $pdo = db();

    $sql = 'DELETE FROM joke WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $_POST['id'] ?? 0, PDO::PARAM_INT);
    $stmt->execute();

    header('location: joke.php');
    exit();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    include 'templates/layout.html.php';
    exit();
}

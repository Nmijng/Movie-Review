<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=comp1841;charset=utf8mb4', 'root', '');
    echo "Database connection established.";
} catch (PDOException $e) {
    echo "Unable to connect: " . $e->getMessage();
}
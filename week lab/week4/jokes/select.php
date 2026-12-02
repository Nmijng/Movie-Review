<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=comp1841;charset=utf8mb4', 'root', '');
    $sql = 'SELECT joketext FROM joke';
    $result = $pdo->query($sql);
    foreach ($result as $row) {
        echo $row['joketext'] . '<br>';
    }
} catch (PDOException $e) {
    echo 'Unable to connect: ' . $e->getMessage();
}
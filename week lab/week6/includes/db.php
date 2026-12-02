<?php
require_once __DIR__ . '/DatabaseConnection.php';

function db() {
    global $pdo;
    return $pdo;
}

<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$title = 'Login';
$loginError = '';
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $loginError = authLogin($username, $_POST['password'] ?? '');

    if (empty($loginError)) {
        header('Location: index.php');
        exit();
    }
}

ob_start();
include 'templates/login.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';

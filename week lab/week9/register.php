<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$title = 'Register';
$registerError = '';
$username = '';
$email = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $registerError = authRegister($username, $email, $_POST['password'] ?? '');

    if (empty($registerError)) {
        header('Location: login.php');
        exit();
    }
}

ob_start();
include 'templates/register.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';

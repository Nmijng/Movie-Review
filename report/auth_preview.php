<?php
// Localhost-only helper for capturing authenticated screenshots in headless Chrome
$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if ($remote !== '127.0.0.1' && $remote !== '::1' && $remote !== 'localhost') {
    http_response_code(403);
    die('Forbidden: Localhost only');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$as = $_GET['as'] ?? 'guest';
if ($as === 'admin') {
    $_SESSION['user'] = [
        'user_id' => 1,
        'username' => 'admin',
        'email' => 'admin@moviereview.local',
        'role' => 'admin'
    ];
} elseif ($as === 'member') {
    $_SESSION['user'] = [
        'user_id' => 3,
        'username' => 'player',
        'email' => 'player@moviereview.local',
        'role' => 'member'
    ];
} else {
    unset($_SESSION['user']);
}

$action = $_GET['action'] ?? 'home';
$_GET['action'] = $action;

// Change directory to root and include index.php
chdir(__DIR__ . '/..');
include 'index.php';
?>

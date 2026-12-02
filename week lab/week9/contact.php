<?php
require_once __DIR__ . '/includes/auth.php';

$success = false;
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error = 'Please fill in all required fields (Name, Email, Message).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // In local environment (XAMPP without sendmail), we simulate/log email dispatch
        $adminEmail = 'admin@jokedb.local';
        $mailBody = "From: $name <$email>\nSubject: $subject\n\n$message";
        // Attempt mail or log
        @mail($adminEmail, "IJDB Contact: " . ($subject ?: 'No subject'), $mailBody, "From: $email");
        $success = true;
    }
}

$title = 'Contact Administrator';

ob_start();
include 'templates/contact.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';

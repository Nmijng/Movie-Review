<?php
$title = 'Internet Joke Database';
require_once __DIR__ . '/includes/auth.php';

ob_start();
include 'templates/home.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';

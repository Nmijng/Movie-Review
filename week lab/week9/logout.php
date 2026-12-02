<?php
require_once __DIR__ . '/includes/auth.php';

authLogout();

header('Location: index.php');
exit();

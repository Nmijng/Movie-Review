<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=comp1841;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

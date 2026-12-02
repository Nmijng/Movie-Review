<?php
/**
 * Shared authentication for the week 5 joke database.
 *
 * Handles the login / registration flow against the users table
 * (see db/users.sql) and keeps the current member in the PHP session.
 * Pages that should only be used by logged in members call
 * authRequireLogin() before touching the database.
 */

const AUTH_SESSION_KEY = 'user';

function authStart() {
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
}

authStart();

function isLoggedIn() {
    authStart();
    return !empty($_SESSION[AUTH_SESSION_KEY]['username']);
}

function currentUser() {
    authStart();
    return isset($_SESSION[AUTH_SESSION_KEY]) ? $_SESSION[AUTH_SESSION_KEY] : null;
}

function findUserByUsername($username, $password = '') {
    $pdo = db();

    $stmt = $pdo->prepare('SELECT user_id, username, email, password_hash FROM users WHERE username = :username LIMIT 1');
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && !empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
        return $user;
    }

    return null;
}

function authLogin($username, $password) {
    $username = trim((string) $username);
    $password = (string) $password;

    if ($username === '' || $password === '') {
        return 'Please enter both username and password.';
    }

    $user = findUserByUsername($username, $password);

    if (!$user) {
        return 'Invalid username or password. Please try again.';
    }

    authStart();
    $_SESSION[AUTH_SESSION_KEY] = array(
        'user_id' => isset($user['user_id']) ? (int) $user['user_id'] : 0,
        'username' => $user['username'],
        'email' => isset($user['email']) ? $user['email'] : '',
    );

    return null;
}

function authRegister($username, $email, $password) {
    $username = trim((string) $username);
    $email = trim((string) $email);
    $password = (string) $password;

    if ($username === '' || strlen($username) < 3) {
        return 'Username must be at least 3 characters long.';
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return 'Username may only contain letters, numbers and underscores.';
    }
    if ($password === '' || strlen($password) < 6) {
        return 'Password must be at least 6 characters long.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }

    $pdo = db();

    $check = $pdo->prepare('SELECT user_id FROM users WHERE username = :username LIMIT 1');
    $check->bindValue(':username', $username, PDO::PARAM_STR);
    $check->execute();
    if ($check->fetch()) {
        return 'That username is already taken. Please choose another one.';
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $insert = $pdo->prepare('INSERT INTO users (username, password_hash, email) VALUES (:username, :password_hash, :email)');
    $insert->bindValue(':username', $username, PDO::PARAM_STR);
    $insert->bindValue(':password_hash', $hash, PDO::PARAM_STR);
    $insert->bindValue(':email', $email, $email === '' ? PDO::PARAM_NULL : PDO::PARAM_STR);
    $insert->execute();

    // Log the new member straight in after a successful registration.
    $user = findUserByUsername($username, $password);
    authStart();
    $_SESSION[AUTH_SESSION_KEY] = array(
        'user_id' => isset($user['user_id']) ? (int) $user['user_id'] : 0,
        'username' => $user['username'],
        'email' => isset($user['email']) ? $user['email'] : '',
    );

    return null;
}

function authLogout() {
    authStart();
    $_SESSION[AUTH_SESSION_KEY] = null;
    $_SESSION = array();
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        if (ini_get('session.use_only_cookies')) {
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
    }
    session_destroy();
}

function authRequireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

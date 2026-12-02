<?php
/**
 * Shared database connection for the week 5 joke database.
 *
 * Every page includes this file and calls db() instead of creating its own
 * PDO instance. Change the constants below if your MySQL server uses a
 * different port, database name or password.
 */
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'comp1841';
const DB_USER = 'root';
const DB_PASS = '';

/**
 * Returns a shared PDO connection.
 *
 * The connection is created once per request and reused. A PDOException is
 * thrown if the connection cannot be established, so callers can keep their
 * existing try/catch blocks.
 *
 * @return PDO
 */
function db()
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST
            . ';port=' . DB_PORT
            . ';dbname=' . DB_NAME
            . ';charset=utf8mb4';

        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    return $pdo;
}

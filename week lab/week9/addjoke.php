<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

authRequireLogin();

if (isset($_POST['joketext'])) {
    try {
        $pdo = db();

        $sql = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
                VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);

        // A joke does not have to have an author, so NULL must be bound as
        // PDO::PARAM_NULL. Binding it as an integer would store 0 and the
        // foreign key would reject it.
        $authorid = (isset($_POST['authorid']) && $_POST['authorid'] !== '')
            ? (int) $_POST['authorid']
            : null;
        $stmt->bindValue(
            ':authorid',
            $authorid,
            $authorid === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );

        $categoryid = (isset($_POST['categoryid']) && $_POST['categoryid'] !== '')
            ? (int) $_POST['categoryid']
            : null;
        $stmt->bindValue(
            ':categoryid',
            $categoryid,
            $categoryid === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );

        $stmt->execute();

        header('location: joke.php');
        exit();
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        include 'templates/layout.html.php';
        exit();
    }
} else {
    try {
        $pdo = db();

        $authors = $pdo->query('SELECT id, name FROM author ORDER BY name')
            ->fetchAll(PDO::FETCH_ASSOC);
        $categories = $pdo->query('SELECT ID AS id, categoryName AS name FROM category ORDER BY categoryName')
            ->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        include 'templates/layout.html.php';
        exit();
    }

    $title = 'Add a new joke';
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
    include 'templates/layout.html.php';
}

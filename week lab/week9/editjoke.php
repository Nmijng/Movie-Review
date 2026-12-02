<?php
// Edit an existing joke.
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

authRequireLogin();

if (isset($_POST['id'])) {
    try {
        $pdo = db();

        $sql = 'UPDATE joke SET joketext = :joketext, authorid = :authorid,
                categoryid = :categoryid WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $authorid = (isset($_POST['authorid']) && $_POST['authorid'] !== '')
            ? (int) $_POST['authorid']
            : null;

        // Chỉ cho phép tác giả đã có trong DB (giống form add, không cho nhập tùy ý).
        $pdo->beginTransaction();
        $valid = null;
        try {
            $check = $pdo->prepare('SELECT id FROM author WHERE id = :id');
            $check->execute(['id' => $authorid]);
            $valid = $check->fetchColumn() !== false;
        } catch (PDOException $e) {
            $valid = false;
        }

        if (!$valid) {
            $pdo->rollBack();
            $title = 'An error has occurred';
            $output = 'Invalid author selected.';
            include 'templates/layout.html.php';
            exit();
        }

        $stmt->bindValue(':authorid', $authorid, PDO::PARAM_INT);
        $categoryid = (isset($_POST['categoryid']) && $_POST['categoryid'] !== '')
            ? (int) $_POST['categoryid']
            : null;
        $stmt->bindValue(
            ':categoryid',
            $categoryid,
            $categoryid === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );
        $stmt->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
        $stmt->execute();

        header('location: joke.php');
        exit();
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        include 'templates/layout.html.php';
        exit();
    }
}

try {
    $pdo = db();
    $id = (int) ($_GET['id'] ?? 0);
    $row = $pdo->prepare('SELECT joketext, authorid, categoryid FROM joke WHERE id = :id');
    $row->execute(['id' => $id]);
    $joke = $row->fetch(PDO::FETCH_ASSOC);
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

$title = 'Edit a joke';
ob_start();
include 'templates/editjoke.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';

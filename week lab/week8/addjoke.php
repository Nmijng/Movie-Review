<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

if (isset($_POST['joketext'])) {
    try {
        $sql = 'INSERT INTO joke SET
            joketext = :joketext,
            jokedate = CURDATE(),
            authorid = :authorid,
            categoryid = :categoryid';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':authorid', !empty($_POST['authors']) ? (int)$_POST['authors'] : null, PDO::PARAM_INT);
        $stmt->bindValue(':categoryid', !empty($_POST['categories']) ? (int)$_POST['categories'] : null, PDO::PARAM_INT);
        $stmt->execute();

        header('location: jokes.php');
        exit();
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
} else {
    $authors = allAuthors($pdo);
    $categories = allCategories($pdo);

    $title = 'Add a new joke';

    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
}

include 'templates/layout.html.php';

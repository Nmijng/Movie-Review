<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

try {
    if (isset($_POST['joketext'])) {
        $sql = 'UPDATE joke SET
            joketext = :joketext,
            authorid = :authorid,
            categoryid = :categoryid
            WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':authorid', !empty($_POST['authors']) ? (int)$_POST['authors'] : null, PDO::PARAM_INT);
        $stmt->bindValue(':categoryid', !empty($_POST['categories']) ? (int)$_POST['categories'] : null, PDO::PARAM_INT);
        $stmt->bindValue(':id', $_POST['jokeid'], PDO::PARAM_INT);
        $stmt->execute();

        header('location: jokes.php');
        exit();
    } else {
        $joke = getJoke($pdo, $_GET['id'] ?? 0);
        $authors = allAuthors($pdo);
        $categories = allCategories($pdo);

        $title = 'Edit joke';

        ob_start();
        include 'templates/editjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing joke: ' . $e->getMessage();
}

include 'templates/layout.html.php';

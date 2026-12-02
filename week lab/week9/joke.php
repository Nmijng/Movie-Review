<?php
// Retrieve all jokes from the database and display them.
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

try {
    $pdo = db();

    // A LEFT JOIN keeps every joke, even the ones that have no author yet.
    $sql = 'SELECT joke.id, joke.joketext, joke.jokedate, joke.authorid,
                   author.name AS authorname, joke.categoryid,
                   category.categoryName AS categoryname
            FROM joke
            LEFT JOIN author ON joke.authorid = author.id
            LEFT JOIN category ON joke.categoryid = category.ID
            ORDER BY joke.id';

    $result = $pdo->query($sql);

    $title = 'Joke list';
    ob_start();
    include 'templates/jokes.html.php';
    $output = '<p><a href="addjoke.php">Add a new joke</a></p>' . ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}

include 'templates/layout.html.php';

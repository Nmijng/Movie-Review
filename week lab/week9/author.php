<?php
// Show the jokes written by one author.
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$authorid = isset($_GET['id']) ? (int) $_GET['id'] : 0;

try {
    $pdo = db();

    $stmt = $pdo->prepare('SELECT id, name FROM author WHERE id = :id');
    $stmt->bindValue(':id', $authorid, PDO::PARAM_INT);
    $stmt->execute();
    $author = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$author) {
        $title = 'Author not found';
        $output = '<p>There is no author with id ' . $authorid . '.</p>';
    } else {
        $sql = 'SELECT joke.id, joke.joketext, joke.jokedate, joke.authorid,
                       author.name AS authorname
                FROM joke
                LEFT JOIN author ON joke.authorid = author.id
                WHERE author.id = :authorid
                ORDER BY joke.id';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':authorid', $authorid, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $authorname = $author['name'];

        $title = 'Jokes by ' . $authorname;

        ob_start();
        include 'templates/author.html.php';
        $output = ob_get_clean();

        ob_start();
        include 'templates/jokes.html.php';
        $output .= ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}

include 'templates/layout.html.php';

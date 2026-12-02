<?php
/**
 * Function Library - COMP1841 Week 9
 * Reusable functions for database operations.
 */

require_once __DIR__ . '/db.php';

function totalJokes($pdo = null) {
    $pdo = $pdo ?: db();
    $query = $pdo->prepare('SELECT COUNT(*) FROM joke');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}

function allJokes($pdo = null) {
    $pdo = $pdo ?: db();
    $sql = 'SELECT joke.id, joke.joketext, joke.jokedate, joke.authorid,
                   author.name AS authorname, author.email AS authoremail,
                   joke.categoryid, category.categoryName AS categoryname
            FROM joke
            LEFT JOIN author ON joke.authorid = author.id
            LEFT JOIN category ON joke.categoryid = category.ID
            ORDER BY joke.id DESC';
    return $pdo->query($sql);
}

function getJoke($id, $pdo = null) {
    $pdo = $pdo ?: db();
    $stmt = $pdo->prepare('SELECT * FROM joke WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function insertJoke($joketext, $authorid, $categoryid, $pdo = null) {
    $pdo = $pdo ?: db();
    $sql = 'INSERT INTO joke SET
            joketext = :joketext,
            jokedate = CURDATE(),
            authorid = :authorid,
            categoryid = :categoryid';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':joketext', $joketext);
    $stmt->bindValue(':authorid', !empty($authorid) ? (int)$authorid : null, PDO::PARAM_INT);
    $stmt->bindValue(':categoryid', !empty($categoryid) ? (int)$categoryid : null, PDO::PARAM_INT);
    return $stmt->execute();
}

function updateJoke($id, $joketext, $authorid, $categoryid, $pdo = null) {
    $pdo = $pdo ?: db();
    $sql = 'UPDATE joke SET
            joketext = :joketext,
            authorid = :authorid,
            categoryid = :categoryid
            WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':joketext', $joketext);
    $stmt->bindValue(':authorid', !empty($authorid) ? (int)$authorid : null, PDO::PARAM_INT);
    $stmt->bindValue(':categoryid', !empty($categoryid) ? (int)$categoryid : null, PDO::PARAM_INT);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    return $stmt->execute();
}

function deleteJoke($id, $pdo = null) {
    $pdo = $pdo ?: db();
    $stmt = $pdo->prepare('DELETE FROM joke WHERE id = :id');
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    return $stmt->execute();
}

function allAuthors($pdo = null) {
    $pdo = $pdo ?: db();
    return $pdo->query('SELECT * FROM author ORDER BY name');
}

function allCategories($pdo = null) {
    $pdo = $pdo ?: db();
    return $pdo->query('SELECT * FROM category ORDER BY categoryName');
}

function getAuthor($id, $pdo = null) {
    $pdo = $pdo ?: db();
    $stmt = $pdo->prepare('SELECT * FROM author WHERE id = :id');
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function getJokesByAuthor($authorid, $pdo = null) {
    $pdo = $pdo ?: db();
    $stmt = $pdo->prepare('SELECT joke.*, category.categoryName AS categoryname
                           FROM joke
                           LEFT JOIN category ON joke.categoryid = category.ID
                           WHERE authorid = :authorid
                           ORDER BY id DESC');
    $stmt->bindValue(':authorid', (int)$authorid, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

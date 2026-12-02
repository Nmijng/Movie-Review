<?php
/**
 * Database Functions Library - COMP1841 Week 8
 */

function totalJokes($pdo) {
    $query = $pdo->prepare('SELECT COUNT(*) FROM joke');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}

function allJokes($pdo) {
    $sql = 'SELECT joke.id, joke.joketext, joke.jokedate, joke.authorid,
                   author.name AS authorname, author.email AS authoremail,
                   joke.categoryid, category.categoryName AS categoryname
            FROM joke
            LEFT JOIN author ON joke.authorid = author.id
            LEFT JOIN category ON joke.categoryid = category.ID
            ORDER BY joke.id DESC';
    return $pdo->query($sql);
}

function getJoke($pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM joke WHERE id = :id');
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    return $stmt->fetch();
}

function allAuthors($pdo) {
    return $pdo->query('SELECT * FROM author ORDER BY name');
}

function allCategories($pdo) {
    return $pdo->query('SELECT * FROM category ORDER BY categoryName');
}

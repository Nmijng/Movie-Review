<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=comp1841;charset=utf8mb4', 'root', '');
    $sql = 'SELECT joketext, jokedate FROM joke ORDER BY id';
    $result = $pdo->query($sql);
    $images = [
        'a8569e875605c662fc5abd96447378bf.jpg',
        'download.jpg',
        'logo.png',
        'meo.webp'
    ];
    echo '<table border="1" cellpadding="10" cellspacing="0">';
    $i = 0;
    foreach ($result as $row) {
        $date = date('D d M Y', strtotime($row['jokedate']));
        $img = $images[$i % count($images)];
        echo '<tr><td style="min-width:300px">' . htmlspecialchars($row['joketext']) . '</td><td style="white-space:nowrap">' . $date . '</td><td><img src="' . htmlspecialchars($img) . '" width="120" alt="joke image"></td></tr>';
        $i++;
    }
    echo '</table>';
} catch (PDOException $e) {
    echo 'Unable to connect: ' . $e->getMessage();
}
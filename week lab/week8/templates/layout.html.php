<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="jokes.css">
    <title><?=$title ?? 'Internet Joke Database'?></title>
</head>
<body>
    <header>
        <h1>Internet Joke Database</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="jokes.php">Jokes List</a></li>
            <li><a href="addjoke.php">Add a new joke</a></li>
        </ul>
    </nav>
    <main>
        <?=$output ?? ''?>
    </main>
    <footer>
        &copy; IJDB 2021 - COMP1841 Week 8: Drop down menus and functions
    </footer>
</body>
</html>

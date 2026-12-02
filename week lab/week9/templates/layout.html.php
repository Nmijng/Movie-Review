<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="jokes.css">
    <title><?php echo $title ?? 'Internet Joke Database'; ?></title>
</head>
<body>
    <header>
        <h1>Internet Joke Database</h1>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="joke.php">Joke List</a></li>
            <li><a href="contact.php">Contact Admin</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="addjoke.php">Add a new Joke</a></li>
                <li>
                    <a href="logout.php">Logout</a>
                    (<?php echo htmlspecialchars(currentUser()['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>)
                </li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main>
        <?php echo $output ?? ''; ?>
    </main>

    <footer>
        &copy; IJDB 2021 - COMP1841 Week 9: Function Library, Admin Area, Email
    </footer>
</body>
</html>

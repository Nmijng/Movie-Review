<h2>Login</h2>
<p>Log in to add and manage jokes in the Internet Joke Database.</p>

<?php if (!empty($loginError)): ?>
    <div class="errors">
        <ul>
            <li><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></li>
        </ul>
    </div>
<?php endif; ?>

<form action="login.php" method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autofocus
        value="<?php echo htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <input type="submit" value="Login">
</form>

<p>Do not have an account yet? <a href="register.php">Register here</a>.</p>

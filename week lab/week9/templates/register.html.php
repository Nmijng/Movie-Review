<h2>Register</h2>
<p>Create an account to add jokes to the Internet Joke Database.</p>

<?php if (!empty($registerError)): ?>
    <div class="errors">
        <ul>
            <li><?php echo htmlspecialchars($registerError, ENT_QUOTES, 'UTF-8'); ?></li>
        </ul>
    </div>
<?php endif; ?>

<form action="register.php" method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required minlength="3"
        value="<?php echo htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required
        value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <input type="submit" value="Create Account">
</form>

<p>Already have an account? <a href="login.php">Login here</a>.</p>

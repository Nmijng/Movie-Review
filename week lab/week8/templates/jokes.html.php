<p><strong><?=$totalJokes?></strong> jokes have been submitted to the Internet Joke Database.</p>

<?php foreach ($jokes as $joke): ?>
<blockquote>
    <p>
        <?=htmlspecialchars($joke['joketext'] ?? '', ENT_QUOTES, 'UTF-8')?>
        <br>
        <em>Category: <?=htmlspecialchars($joke['categoryname'] ?? 'Uncategorised', ENT_QUOTES, 'UTF-8')?></em>
        (by
        <?php if (!empty($joke['authoremail'])): ?>
            <a href="mailto:<?=htmlspecialchars($joke['authoremail'], ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($joke['authorname'] ?? 'unknown', ENT_QUOTES, 'UTF-8')?></a>
        <?php else: ?>
            <?=htmlspecialchars($joke['authorname'] ?? 'unknown', ENT_QUOTES, 'UTF-8')?>
        <?php endif; ?>
        )
        <a href="editjoke.php?id=<?=(int)$joke['id']?>">Edit</a>
    </p>

    <form action="deletejoke.php" method="post">
        <input type="hidden" name="id" value="<?=(int)$joke['id']?>">
        <input type="submit" value="Delete">
    </form>
</blockquote>
<?php endforeach; ?>

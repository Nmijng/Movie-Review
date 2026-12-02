<?php foreach ($jokes as $joke): ?>
<blockquote>
    <p>
        <?=htmlspecialchars($joke['joketext'] ?? '', ENT_QUOTES, 'UTF-8')?>
        (by
        <?php if (!empty($joke['email'])): ?>
            <a href="mailto:<?=htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($joke['name'] ?? 'unknown', ENT_QUOTES, 'UTF-8')?></a>
        <?php else: ?>
            <?=htmlspecialchars($joke['name'] ?? 'unknown', ENT_QUOTES, 'UTF-8')?>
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

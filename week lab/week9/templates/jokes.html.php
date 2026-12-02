<?php foreach ($result as $row): ?>
    <blockquote>
        <p>
            <?php echo htmlspecialchars(trim($row['joketext'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
            <br>
            <?php echo htmlspecialchars($row['categoryname'] ?? 'uncategorised', ENT_QUOTES, 'UTF-8'); ?>
            (by
            <?php if (!empty($row['authorid'])): ?>
                <a href="author.php?id=<?php echo (int) $row['authorid']; ?>"><?php
                    echo htmlspecialchars($row['authorname'] ?? 'unknown', ENT_QUOTES, 'UTF-8');
                ?></a>
            <?php else: ?>
                unknown
            <?php endif; ?>
            )
        </p>

        <p><a href="editjoke.php?id=<?php echo (int) $row['id']; ?>">Edit</a></p>

        <form action="deletejoke.php" method="post">
            <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
            <input type="submit" value="Delete">
        </form>
    </blockquote>
<?php endforeach; ?>

<form action="editjoke.php" method="post">
    <input type="hidden" name="id" value="<?php echo (int) ($_GET['id'] ?? 0); ?>" />

    <label for="joketext">Edit your joke here:</label>
    <textarea id="joketext" name="joketext" rows="3" cols="40"
        required><?php echo htmlspecialchars($joke['joketext'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

    <label for="authorid">Author:</label>
    <select id="authorid" name="authorid">
        <option value="">-- unknown --</option>
        <?php foreach ($authors as $author): ?>
            <option value="<?php echo (int) $author['id']; ?>">
                <?php echo htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="categoryid">Category:</label>
    <select id="categoryid" name="categoryid">
        <option value="">-- select a category --</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?php echo (int) $category['id']; ?>"
                <?php echo (int) ($joke['categoryid'] ?? 0) === (int) $category['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>


    <input type="submit" value="Update">
</form>

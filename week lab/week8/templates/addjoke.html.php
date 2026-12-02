<form action="" method="post">
    <label for="joketext">Type your joke here:</label>
    <textarea name="joketext" id="joketext" rows="3" cols="40"></textarea>

    <label for="authors">Select an author:</label>
    <select name="authors" id="authors">
        <option value="">-- select an author --</option>
        <?php foreach ($authors as $author): ?>
            <option value="<?=(int)$author['id']?>"><?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>

    <label for="categories">Select a category:</label>
    <select name="categories" id="categories">
        <option value="">-- select a category --</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?=(int)($category['ID'] ?? $category['id'])?>"><?=htmlspecialchars($category['categoryName'] ?? $category['name'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Add">
</form>

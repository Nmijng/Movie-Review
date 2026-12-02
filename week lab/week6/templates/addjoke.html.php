<form action="" method="post">
    <label for="joketext">Type your joke here:</label>
    <textarea name="joketext" id="joketext" rows="3" cols="40"></textarea>

    <label for="authorid">Author:</label>
    <select name="authorid" id="authorid">
        <?php foreach ($authors as $author): ?>
            <option value="<?=(int)$author['id']?>"><?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Add">
</form>

<form action="" method="post">
    <input type="hidden" name="jokeid" value="<?=(int)$joke['id']?>">

    <label for="joketext">Edit your joke here:</label>
    <textarea name="joketext" id="joketext" rows="3" cols="40"><?=htmlspecialchars($joke['joketext'] ?? '', ENT_QUOTES, 'UTF-8')?></textarea>

    <label for="authors">Author:</label>
    <select name="authors" id="authors">
        <option value="">-- select an author --</option>
        <?php foreach ($authors as $author): ?>
            <option value="<?=(int)$author['id']?>" <?=(isset($joke['authorid']) && $joke['authorid'] == $author['id']) ? 'selected' : ''?>>
                <?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="categories">Category:</label>
    <select name="categories" id="categories">
        <option value="">-- select a category --</option>
        <?php foreach ($categories as $category): ?>
            <?php $catId = (int)($category['ID'] ?? $category['id']); ?>
            <option value="<?=$catId?>" <?=(isset($joke['categoryid']) && $joke['categoryid'] == $catId) ? 'selected' : ''?>>
                <?=htmlspecialchars($category['categoryName'] ?? $category['name'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Save">
</form>

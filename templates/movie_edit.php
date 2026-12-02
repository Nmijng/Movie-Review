<section class="movie-form-container">
    <h2>Edit Movie</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="index.php?action=edit&amp;id=<?php echo (int)$movie['movie_id']; ?>" method="POST" enctype="multipart/form-data" class="movie-form">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
        <!-- Hidden field to keep existing image if no new image is uploaded -->
        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($movie['image_path']); ?>">

        <div class="form-group">
            <label for="title">Movie Title:</label>
            <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($movie['title']); ?>">
        </div>

        <div class="form-group">
            <label>Genres <small>(Click to select one or more)</small>:</label>
            <div class="genre-chip-grid" role="group" aria-label="Select movie genres">
                <?php $selectedGenreIds = array_map('intval', (array)($movie['genre_ids'] ?? array())); ?>
                <?php foreach ($genres as $genre): ?>
                    <?php $isSelected = in_array((int)$genre['genre_id'], $selectedGenreIds, true); ?>
                    <label class="genre-chip-option">
                        <input type="checkbox" name="genre_ids[]" value="<?php echo (int)$genre['genre_id']; ?>" <?php echo $isSelected ? 'checked' : ''; ?>>
                        <span class="genre-chip-pill"><i class="fa-solid fa-check" aria-hidden="true"></i> <?php echo htmlspecialchars($genre['genre_name']); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($movie['description']); ?></textarea>
            <small class="form-hint">Ratings are calculated automatically from accepted community reviews.</small>
        </div>

        <div class="form-group">
            <label for="image">Update Movie Poster (Leave blank to keep current):</label>
            <?php if ($movie['image_path']): ?>
                <div class="current-image">
                    <p>Current Image:</p>
                    <img src="uploads/<?php echo htmlspecialchars($movie['image_path']); ?>" alt="Current poster" style="max-width: 150px; border-radius: 5px; margin-bottom: 10px;">
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Movie</button>
            <a href="index.php?action=list" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</section>

<style>
.movie-form-container {
    max-width: 600px;
    margin: 0 auto;
    background: var(--card);
    padding: 30px;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: 0 4px 15px rgba(0,0,0,0.35);
}
.movie-form-container h2 {
    text-align: center;
    color: var(--text);
    margin-bottom: 25px;
}
.movie-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.form-group label {
    font-weight: 600;
    color: var(--text-2);
}
.form-group input, .form-group select, .form-group textarea {
    padding: 10px;
    border: 1px solid var(--border);
    border-radius: 5px;
    background: var(--input);
    color: var(--text);
    font-size: 1rem;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color: var(--accent);
}
.form-group textarea { resize: vertical; }
.current-image {
    margin-bottom: 10px;
    font-size: 0.9rem;
    color: var(--text-2);
}
.form-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 10px;
}
.form-hint {
    font-size: 0.85rem;
    color: var(--muted);
}
.genre-chip-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.genre-chip-option {
    position: relative;
    cursor: pointer;
    margin: 0;
}
.genre-chip-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}
.genre-chip-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--panel);
    color: var(--text-2);
    font-size: 0.88rem;
    font-weight: 600;
    transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, transform 0.12s ease;
    user-select: none;
}
.genre-chip-pill i {
    font-size: 0.75rem;
    display: none;
}
.genre-chip-option:hover .genre-chip-pill {
    border-color: var(--accent);
    color: var(--text);
}
.genre-chip-option input:checked + .genre-chip-pill {
    background: var(--accent);
    border-color: var(--accent);
    color: #ffffff;
    box-shadow: 0 4px 12px var(--accent-glow);
}
.genre-chip-option input:checked + .genre-chip-pill i {
    display: inline-block;
}
.genre-chip-option input:focus-visible + .genre-chip-pill {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
}
</style>

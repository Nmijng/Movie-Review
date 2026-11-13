<section class="container movie-list-container">
    <div class="section-head manage-movies-head">
        <div>
            <h1 class="section-title">Manage Movies</h1>
            <p class="manage-subtitle">Add, edit, or delete the movie records stored in the database.</p>
        </div>
        <div class="manage-movies-top-actions">
            <a href="index.php?action=games" class="btn btn-ghost btn-sm manage-btn-subtle"><i class="fa-solid fa-eye" style="margin-right: 6px;"></i> Public Catalogue</a>
            <a href="index.php?action=add" class="btn btn-primary btn-sm manage-btn-primary"><i class="fa-solid fa-plus" style="margin-right: 6px;"></i> Add New Movie</a>
        </div>
    </div>
    <?php if (!empty($flash)): ?>
        <div class="alert <?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>" role="status">
            <?php echo htmlspecialchars($flash['text']); ?>
        </div>
    <?php endif; ?>

    <div class="movie-grid">
        <?php if (empty($movies)): ?>
            <p>No movies found in the database.</p>
        <?php else: ?>
            <?php foreach ($movies as $movie): ?>
                <?php
                    $rawImg = trim((string)($movie['image_path'] ?? ''));
                    if ($rawImg === '') {
                        $imgSrc = 'assets/img/placeholder.svg';
                    } elseif (strpos($rawImg, '/') !== false) {
                        $imgSrc = $rawImg;
                    } else {
                        $imgSrc = 'uploads/' . $rawImg;
                    }
                    $genreClass = 'genre-' . strtolower(preg_replace('/[^a-z0-9]+/i', '-', (string)($movie['genre_name'] ?? 'other')));
                    $starRating = number_format(min(5, max(0, ((float)($movie['rating'] ?? 0)) / 2)), 1);
                ?>
                <article class="movie-card">
                    <div class="movie-image">
                        <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder.svg';">
                        <span class="movie-rating-pill"><i class="fa-solid fa-star"></i> <?php echo htmlspecialchars($starRating); ?>/5</span>
                    </div>
                    <div class="movie-details">
                        <h3><a href="index.php?action=detail&amp;id=<?php echo (int)$movie['movie_id']; ?>"><?php echo htmlspecialchars($movie['title']); ?></a></h3>
                        <span class="genre-tag <?php echo htmlspecialchars($genreClass); ?>"><?php echo htmlspecialchars($movie['genre_name']); ?></span>
                        <p class="description"><?php echo htmlspecialchars($movie['description']); ?></p>
                        <div class="movie-actions">
                            <a href="index.php?action=edit&amp;id=<?php echo (int)$movie['movie_id']; ?>" class="btn btn-edit"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                            <form action="index.php?action=delete" method="post" class="delete-movie-form" onsubmit="return confirm('Delete <?php echo htmlspecialchars($movie['title'], ENT_QUOTES); ?>? This cannot be undone.');">
                                <input type="hidden" name="id" value="<?php echo (int)$movie['movie_id']; ?>">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                <button type="submit" class="btn btn-delete"><i class="fa-solid fa-trash-can"></i> Delete</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<style>
.movie-list-container {
    padding: 36px 24px 64px;
}
.manage-movies-head {
    align-items: flex-end;
    margin-bottom: 24px;
    padding-bottom: 18px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    flex-wrap: wrap;
}
.manage-movies-top-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}
.manage-btn-subtle {
    background: #0e1e2e;
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #cbd5e1;
}
.manage-btn-subtle:hover {
    background: #152b41;
    border-color: rgba(255, 255, 255, 0.24);
    color: #fff;
}
.manage-btn-primary {
    background: #d8366d;
    border: 1px solid #d8366d;
    box-shadow: none;
}
.manage-btn-primary:hover {
    background: #c02b5e;
    border-color: #c02b5e;
    box-shadow: none;
}
.movie-list-container h1 {
    font-size: 30px;
    font-weight: 700;
    color: #f8fafc;
    letter-spacing: -0.5px;
    margin: 0;
}
.manage-subtitle { color: #94a3b8; margin: 4px 0 0; font-size: 14px; }
.movie-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
}
.movie-card {
    display: flex;
    flex-direction: column;
    background: #0d1d2d;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.2s ease, border-color 0.2s ease;
}
.movie-card:hover {
    transform: translateY(-2px);
    border-color: rgba(255, 255, 255, 0.22);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
}
.movie-image {
    position: relative;
    aspect-ratio: 2 / 3;
    background: #091521;
    overflow: hidden;
}
.movie-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
}
.movie-card:hover .movie-image img {
    transform: scale(1.03);
}
.movie-rating-pill {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(7, 15, 24, 0.86);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #f8fafc;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 7px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.movie-rating-pill i {
    color: #e5b842;
    font-size: 10px;
}
.movie-details {
    padding: 12px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.movie-details h3 {
    font-size: 14px;
    font-weight: 700;
    color: #f1f5f9;
    margin: 0 0 6px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 36px;
}
.movie-details h3 a {
    color: inherit;
    text-decoration: none;
    transition: color 0.15s;
}
.movie-details h3 a:hover {
    color: #e83e78;
}
.movie-list-container .genre-tag {
    align-self: flex-start;
    margin-bottom: 8px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #94a3b8;
    font-weight: 600;
    font-size: 11px;
    border-radius: 5px;
    padding: 2px 7px;
}
.movie-details .description {
    color: #8ea0b2;
    font-size: 12px;
    line-height: 1.45;
    margin: 0 0 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}
.movie-actions {
    display: flex;
    gap: 6px;
    align-items: center;
    padding-top: 10px;
    border-top: 1px solid rgba(255, 255, 255, 0.07);
}
.delete-movie-form { margin: 0; flex: 1; }
.btn-edit {
    flex: 1;
    background: #14283c;
    color: #cbd5e1;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 6px;
    padding: 6px 8px;
    font-size: 12px;
    font-weight: 600;
    gap: 5px;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
.btn-edit:hover {
    background: #1d3854;
    border-color: rgba(255, 255, 255, 0.25);
    color: #fff;
}
.btn-delete {
    width: 100%;
    background: transparent;
    color: #94a3b8;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 6px;
    padding: 6px 8px;
    font-size: 12px;
    font-weight: 600;
    gap: 5px;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
.btn-delete:hover {
    background: rgba(220, 38, 38, 0.16);
    border-color: rgba(220, 38, 38, 0.45);
    color: #fca5a5;
}
@media (max-width: 992px) { .movie-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 768px) { .movie-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 480px) { .movie-grid { grid-template-columns: 1fr; } }
</style>

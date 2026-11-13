<article class="game-card">
    <a href="index.php?action=detail&amp;id=<?php echo (int)$game['game_id']; ?>" class="game-card-link">
        <div class="game-card-cover">
            <img src="<?php echo htmlspecialchars($game['image_path']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder.svg';">
            <?php
            $cardAge = !empty($game['platforms'][0]) ? $game['platforms'][0] : 'PG-13';
            $cardAgeClass = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $cardAge));
            $releaseRaw = isset($game['release_date']) ? (string)$game['release_date'] : '';
            $releaseYear = ($releaseRaw !== '' && strtotime($releaseRaw) !== false) ? date('Y', strtotime($releaseRaw)) : $releaseRaw;
            ?>
            <span class="game-rating-badge game-age-badge featured-age-<?php echo htmlspecialchars($cardAgeClass); ?>"><?php echo htmlspecialchars($cardAge); ?></span>
            <span class="game-card-score-pill" aria-hidden="true">
                <i class="fa-solid fa-star"></i> <?php echo htmlspecialchars($game['rating']); ?>
            </span>
            <span class="game-card-overlay">
                <span class="game-card-play-icon" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
                <span class="game-card-view">View Details &rarr;</span>
            </span>
        </div>
        <div class="game-card-info">
            <div class="game-card-top-meta">
                <div class="game-card-stars" aria-label="Rating <?php echo htmlspecialchars($game['rating']); ?> out of 5">
                    <span class="star star-full">&#9733;</span> <span class="rating-val"><?php echo htmlspecialchars($game['rating']); ?>/5</span>
                </div>
                <?php if ($releaseYear !== ''): ?>
                    <span class="game-card-year"><?php echo htmlspecialchars($releaseYear); ?></span>
                <?php endif; ?>
            </div>
            <h3 class="game-card-title"><?php echo htmlspecialchars($game['title']); ?></h3>
            <div class="game-card-meta">
                <span class="game-card-genres">
                    <?php foreach (array_slice((array)$game['genres'], 0, 2) as $genreName): ?>
                        <?php $genreClass = 'genre-' . strtolower(preg_replace('/[^a-z0-9]+/i', '-', $genreName)); ?>
                        <span class="genre-tag <?php echo htmlspecialchars($genreClass); ?>"><?php echo htmlspecialchars($genreName); ?></span>
                    <?php endforeach; ?>
                </span>
            </div>
            <div class="game-card-reviews">
                <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
                <span><?php echo number_format((int)$game['review_count']); ?> reviews</span>
            </div>
        </div>
    </a>
</article>

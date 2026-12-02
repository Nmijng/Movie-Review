<?php include 'templates/header.php'; ?>

<?php
// Genre styling configuration: icons, signature colors, descriptions
$genreMeta = array(
    'Action' => array(
        'icon' => 'fa-solid fa-fire-flame-curved',
        'color' => '#ef4444',
        'gradient' => 'linear-gradient(135deg, rgba(239, 68, 68, 0.35) 0%, rgba(185, 28, 28, 0.08) 100%)',
        'border' => 'rgba(239, 68, 68, 0.45)',
        'theme' => 'genre-action',
        'desc' => 'Adrenaline-fueled blockbusters, martial arts & epic showdowns'
    ),
    'Sci-Fi' => array(
        'icon' => 'fa-solid fa-rocket',
        'color' => '#06b6d4',
        'gradient' => 'linear-gradient(135deg, rgba(6, 182, 212, 0.35) 0%, rgba(14, 116, 144, 0.08) 100%)',
        'border' => 'rgba(6, 182, 212, 0.45)',
        'theme' => 'genre-scifi',
        'desc' => 'Distant cosmos, cyberpunk futures & mind-bending realities'
    ),
    'Drama' => array(
        'icon' => 'fa-solid fa-masks-theater',
        'color' => '#8b5cf6',
        'gradient' => 'linear-gradient(135deg, rgba(139, 92, 246, 0.35) 0%, rgba(109, 40, 217, 0.08) 100%)',
        'border' => 'rgba(139, 92, 246, 0.45)',
        'theme' => 'genre-drama',
        'desc' => 'Profound emotional journeys, character depth & cinematic masterpieces'
    ),
    'Horror' => array(
        'icon' => 'fa-solid fa-ghost',
        'color' => '#f43f5e',
        'gradient' => 'linear-gradient(135deg, rgba(244, 63, 94, 0.35) 0%, rgba(159, 18, 57, 0.08) 100%)',
        'border' => 'rgba(244, 63, 94, 0.45)',
        'theme' => 'genre-horror',
        'desc' => 'Supernatural dread, psychological terror & spine-chilling suspense'
    ),
    'Comedy' => array(
        'icon' => 'fa-solid fa-face-laugh-beam',
        'color' => '#f59e0b',
        'gradient' => 'linear-gradient(135deg, rgba(245, 158, 11, 0.35) 0%, rgba(180, 83, 9, 0.08) 100%)',
        'border' => 'rgba(245, 158, 11, 0.45)',
        'theme' => 'genre-comedy',
        'desc' => 'Hilarious comedy, witty humor & feel-good entertaining stories'
    ),
    'Crime' => array(
        'icon' => 'fa-solid fa-handcuffs',
        'color' => '#94a3b8',
        'gradient' => 'linear-gradient(135deg, rgba(148, 163, 184, 0.35) 0%, rgba(51, 65, 85, 0.1) 100%)',
        'border' => 'rgba(148, 163, 184, 0.45)',
        'theme' => 'genre-crime',
        'desc' => 'Underworld syndicates, suspenseful noir mysteries & master heists'
    ),
    'Animation' => array(
        'icon' => 'fa-solid fa-wand-magic-sparkles',
        'color' => '#ec4899',
        'gradient' => 'linear-gradient(135deg, rgba(236, 72, 153, 0.35) 0%, rgba(157, 23, 77, 0.08) 100%)',
        'border' => 'rgba(236, 72, 153, 0.45)',
        'theme' => 'genre-animation',
        'desc' => 'Spellbinding visual art, enchanting worlds & imaginative stories'
    ),
    'Romance' => array(
        'icon' => 'fa-solid fa-heart',
        'color' => '#fb7185',
        'gradient' => 'linear-gradient(135deg, rgba(251, 113, 133, 0.35) 0%, rgba(190, 18, 60, 0.08) 100%)',
        'border' => 'rgba(251, 113, 133, 0.45)',
        'theme' => 'genre-romance',
        'desc' => 'Passionate loves, timeless romance & heartwarming connections'
    ),
    'Adventure' => array(
        'icon' => 'fa-solid fa-compass',
        'color' => '#10b981',
        'gradient' => 'linear-gradient(135deg, rgba(16, 185, 129, 0.35) 0%, rgba(4, 120, 87, 0.08) 100%)',
        'border' => 'rgba(16, 185, 129, 0.45)',
        'theme' => 'genre-adventure',
        'desc' => 'Daring expeditions, wilderness journeys & legendary quests'
    ),
    'Thriller' => array(
        'icon' => 'fa-solid fa-bolt',
        'color' => '#3b82f6',
        'gradient' => 'linear-gradient(135deg, rgba(59, 130, 246, 0.35) 0%, rgba(29, 78, 216, 0.08) 100%)',
        'border' => 'rgba(59, 130, 246, 0.45)',
        'theme' => 'genre-thriller',
        'desc' => 'Edge-of-your-seat suspense, tension & unforgettable plot twists'
    ),
);
?>

<!-- Top 10 Strips -->

<?php
$top10Strips = array(
    array(
        'id' => 'top10-ranking',
        'title' => 'Top 10 Movies',
        'items' => !empty($discover['top10_movies']) ? $discover['top10_movies'] : $discover['popular'],
        'cta_url' => 'index.php?action=movies&type=movie&sort=rating',
        'cta_label' => 'All Movies',
        'aria_prefix' => 'Top 10 Movies',
    ),
    array(
        'id' => 'top10-tv-ranking',
        'title' => 'Top 10 TV Shows',
        'items' => !empty($discover['top10_tv']) ? $discover['top10_tv'] : array(),
        'cta_url' => 'index.php?action=movies&type=tv&sort=rating',
        'cta_label' => 'All TV Shows',
        'aria_prefix' => 'Top 10 TV Shows',
    ),
);
?>

<?php foreach ($top10Strips as $strip): ?>
<?php if (empty($strip['items'])) { continue; } ?>
<?php
    $totalStripItems = count($strip['items']);
    $firstItem = $strip['items'][0];
    $firstGenres = is_array($firstItem['genres']) ? $firstItem['genres'] : array($firstItem['genres']);
    $firstGenreText = implode(' • ', array_slice($firstGenres, 0, 2));
?>
<section class="section netflix-top10-section arc-top10-section" id="<?php echo htmlspecialchars($strip['id']); ?>">
    <div class="container arc-top10-container">
        <div class="netflix-section-header">
            <div class="netflix-header-left">
                <span class="top10-red-bar" aria-hidden="true"></span>
                <h2 class="netflix-section-title"><?php echo htmlspecialchars($strip['title']); ?></h2>
                <span class="arc-range-badge" data-arc-range aria-live="polite">#1 / <?php echo $totalStripItems; ?></span>
            </div>
            <div class="netflix-header-actions">
                <div class="arc-header-nav" aria-label="<?php echo htmlspecialchars($strip['aria_prefix']); ?> navigation">
                    <button type="button" class="arc-nav-btn arc-prev-btn" data-arc-prev aria-label="Previous <?php echo htmlspecialchars($strip['aria_prefix']); ?>">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="arc-nav-btn arc-next-btn" data-arc-next aria-label="Next <?php echo htmlspecialchars($strip['aria_prefix']); ?>">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
                <a href="<?php echo htmlspecialchars($strip['cta_url']); ?>" class="btn btn-ghost btn-sm">
                    <span><?php echo htmlspecialchars($strip['cta_label']); ?></span> <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="arc-carousel fan-carousel" data-arc-carousel data-carousel-id="<?php echo htmlspecialchars($strip['id']); ?>">
            <button type="button" class="arc-side-btn prev-btn" data-arc-prev-side aria-label="Previous <?php echo htmlspecialchars($strip['aria_prefix']); ?>">
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>

            <div class="arc-carousel-viewport fan-stage" data-arc-viewport tabindex="0" role="region" aria-label="<?php echo htmlspecialchars($strip['aria_prefix']); ?> Showcase Carousel">
                <div class="arc-carousel-track fan-track" data-arc-track>
                    <?php foreach ($strip['items'] as $index => $game): ?>
                        <?php
                            $rank = (int)$index + 1;
                            $age = isset($game['platforms'][0]) ? $game['platforms'][0] : 'PG-13';
                            $genreList = is_array($game['genres']) ? $game['genres'] : array($game['genres']);
                            $primaryGenre = !empty($genreList[0]) ? $genreList[0] : 'Cinema';
                            $genreText = implode(' • ', array_slice($genreList, 0, 2));
                            $detailUrl = 'index.php?action=detail&id=' . (int)$game['game_id'];
                        ?>
                        <article
                            class="arc-poster-card netflix-top10-card"
                            data-arc-card
                            data-rank="<?php echo $rank; ?>"
                            data-card-index="<?php echo (int)$index; ?>"
                            data-title="<?php echo htmlspecialchars($game['title']); ?>"
                            data-genre="<?php echo htmlspecialchars($genreText); ?>"
                            data-rating="<?php echo htmlspecialchars($game['rating']); ?>"
                            data-age="<?php echo htmlspecialchars($age); ?>"
                            data-reviews="<?php echo number_format((int)$game['review_count']); ?>"
                            data-url="<?php echo htmlspecialchars($detailUrl); ?>"
                        >
                            <div class="arc-poster-box">
                                <a href="<?php echo htmlspecialchars($detailUrl); ?>" class="arc-poster-link" aria-label="View <?php echo htmlspecialchars($game['title']); ?> rank <?php echo $rank; ?>">
                                    <div class="arc-poster-frame">
                                        <img src="<?php echo htmlspecialchars($game['image_path']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?> poster" loading="lazy" onerror="this.onerror=null;this.src='assets/img/placeholder.svg';">

                                        <span class="arc-rank-number" data-rank="<?php echo $rank; ?>" aria-label="Rank <?php echo $rank; ?>"><?php echo $rank; ?></span>

                                        <span class="netflix-card-age-pill"><?php echo htmlspecialchars($age); ?></span>

                                        <span class="netflix-card-rating-pill">
                                            <i class="fa-solid fa-star" aria-hidden="true"></i> <?php echo htmlspecialchars($game['rating']); ?>
                                        </span>

                                        <div class="netflix-hover-overlay">
                                            <div class="netflix-play-btn" aria-hidden="true">
                                                <i class="fa-solid fa-play"></i>
                                            </div>
                                            <div class="netflix-hover-details">
                                                <h4 class="netflix-hover-title"><?php echo htmlspecialchars($game['title']); ?></h4>
                                                <p class="netflix-hover-genre"><?php echo htmlspecialchars($genreText); ?></p>
                                                <span class="netflix-hover-cta">Read Reviews &rarr;</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="button" class="arc-side-btn next-btn" data-arc-next-side aria-label="Next <?php echo htmlspecialchars($strip['aria_prefix']); ?>">
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>

            <div class="fan-spotlight-meta" data-fan-meta>
                <div class="fan-spotlight-title-row">
                    <span class="fan-spotlight-rank" data-fan-rank>#1</span>
                    <h3 class="fan-spotlight-title">
                        <a href="index.php?action=detail&amp;id=<?php echo (int)$firstItem['game_id']; ?>" data-fan-title><?php echo htmlspecialchars($firstItem['title']); ?></a>
                    </h3>
                </div>
                <div class="fan-spotlight-sub">
                    <span class="fan-spotlight-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> <span data-fan-rating><?php echo htmlspecialchars($firstItem['rating']); ?></span></span>
                    <span class="fan-spotlight-dot" aria-hidden="true">•</span>
                    <span data-fan-genre><?php echo htmlspecialchars($firstGenreText); ?></span>
                    <span class="fan-spotlight-dot" aria-hidden="true">•</span>
                    <span><i class="fa-regular fa-comment-dots" aria-hidden="true"></i> <span data-fan-reviews><?php echo number_format((int)$firstItem['review_count']); ?></span> reviews</span>
                </div>
            </div>

            <div class="arc-carousel-dots" data-arc-dots aria-label="<?php echo htmlspecialchars($strip['aria_prefix']); ?> items"></div>
        </div>
    </div>
</section>
<?php endforeach; ?>

<!-- SECTION 2: BROWSE BY GENRE -->
<section class="section discover-genres-section" id="browse-genres">
    <div class="container">
        <div class="section-head-cinema">
            <div class="head-cinema-left">
                <span class="section-tag-cinema purple"><i class="fa-solid fa-layer-group"></i> Cinematic Universes</span>
                <h2 class="section-title-cinema">Browse by Genre</h2>
                <p class="section-desc-cinema">Discover curated collections categorized by mood, theme, and storytelling atmosphere.</p>
            </div>
            <div class="head-cinema-right">
                <a href="index.php?action=movies" class="btn btn-ghost btn-sm">Explore All Movies &rarr;</a>
            </div>
        </div>

        <div class="cinema-genres-grid">
            <?php foreach ($discover['genres'] as $g): ?>
                <?php
                    $count = $discover['genre_counts'][$g] ?? 0;
                    $meta = $genreMeta[$g] ?? array(
                        'icon' => 'fa-solid fa-film',
                        'color' => '#6366f1',
                        'gradient' => 'linear-gradient(135deg, rgba(99, 102, 241, 0.35) 0%, rgba(67, 56, 202, 0.08) 100%)',
                        'border' => 'rgba(99, 102, 241, 0.45)',
                        'theme' => 'genre-default',
                        'desc' => 'Explore celebrated titles in this genre category'
                    );
                    $sampleImg = $discover['genre_samples'][$g] ?? '';
                ?>
                <a href="index.php?action=movies&amp;genre=<?php echo urlencode($g); ?>" class="cinema-genre-card <?php echo $meta['theme']; ?>" style="--genre-color: <?php echo $meta['color']; ?>; --genre-gradient: <?php echo $meta['gradient']; ?>; --genre-border: <?php echo $meta['border']; ?>;" aria-label="Explore <?php echo htmlspecialchars($g); ?> movies (<?php echo (int)$count; ?> titles)">
                    <?php if (!empty($sampleImg)): ?>
                        <div class="genre-backdrop" style="background-image: url('<?php echo htmlspecialchars($sampleImg); ?>');" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div class="genre-tint" aria-hidden="true"></div>

                    <div class="genre-card-body">
                        <div class="genre-card-top-row">
                            <span class="genre-icon-container">
                                <i class="<?php echo $meta['icon']; ?>" aria-hidden="true"></i>
                            </span>
                            <span class="genre-count-tag">
                                <?php echo (int)$count; ?> <?php echo $count === 1 ? 'Movie' : 'Movies'; ?>
                            </span>
                        </div>

                        <div class="genre-card-bottom-row">
                            <h3 class="genre-name"><?php echo htmlspecialchars($g); ?></h3>
                            <p class="genre-tagline"><?php echo htmlspecialchars($meta['desc']); ?></p>
                            <div class="genre-link-action">
                                <span class="genre-link-label">Browse collection</span>
                                <span class="genre-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 3: NEW RELEASES -->
<section class="section discover-row-section" id="new-releases">
    <div class="container">
        <div class="section-head-cinema">
            <div class="head-cinema-left">
                <span class="section-tag-cinema cyan"><i class="fa-solid fa-sparkles"></i> Premiere Cinema</span>
                <h2 class="section-title-cinema">New Releases</h2>
                <p class="section-desc-cinema">The freshest arrivals, recent theatrical releases, and newly rated editions.</p>
            </div>
            <div class="head-cinema-right">
                <a href="index.php?action=movies&amp;sort=recent" class="btn btn-ghost btn-sm">View All New Releases &rarr;</a>
            </div>
        </div>
        <div class="game-grid">
            <?php foreach ($discover['recently_added'] as $game): ?>
                <?php include 'templates/game_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 4: MOST REVIEWED -->
<section class="section discover-row-section" id="most-reviewed">
    <div class="container">
        <div class="section-head-cinema">
            <div class="head-cinema-left">
                <span class="section-tag-cinema amber"><i class="fa-solid fa-comments"></i> Audience Consensus</span>
                <h2 class="section-title-cinema">Most Reviewed Titles</h2>
                <p class="section-desc-cinema">The most discussed, passionate, and widely rated movies by community critics.</p>
            </div>
            <div class="head-cinema-right">
                <a href="index.php?action=movies&amp;sort=mostReviewed" class="btn btn-ghost btn-sm">View All Top Reviewed &rarr;</a>
            </div>
        </div>
        <div class="game-grid">
            <?php foreach ($discover['most_reviewed'] as $game): ?>
                <?php include 'templates/game_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'templates/footer.php'; ?>

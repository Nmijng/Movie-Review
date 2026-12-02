<?php include 'templates/header.php'; ?>
<?php
    $heroCandidates = !empty($home_hero_movies) && is_array($home_hero_movies)
        ? $home_hero_movies
        : (!empty($home_hero_movie) ? array($home_hero_movie) : (!empty($featured_movies) ? array($featured_movies[0]) : array()));

    $heroSlides = array();
    foreach ($heroCandidates as $item) {
        $poster = !empty($item['image_path']) ? $item['image_path'] : 'assets/img/placeholder.svg';
        $tKey = trim(preg_replace('/[^a-z0-9]+/i', '_', strtolower((string) ($item['title'] ?? ''))), '_');
        $localTrailerPath = 'uploads/trailers/' . $tKey . '.mp4';
        $hasLocalTrailer = is_file(__DIR__ . '/../' . $localTrailerPath);
        $tId = !empty($item['trailer_id'])
            ? $item['trailer_id']
            : (!empty($gameController) && method_exists($gameController, 'getTrailerId') ? $gameController->getTrailerId($item['title'] ?? '') : '');
        $tStart = isset($item['trailer_start'])
            ? (int) $item['trailer_start']
            : (!empty($gameController) && method_exists($gameController, 'getTrailerStartTime') ? $gameController->getTrailerStartTime($item['title'] ?? '') : 0);
        $yr = !empty($item['release_date']) ? date('Y', strtotime($item['release_date'])) : '';
        $gn = !empty($item['genres']) ? implode(', ', $item['genres']) : 'Genre unavailable';
        $rt = isset($item['rating']) ? number_format((float) $item['rating'], 1) : '—';
        $heroSlides[] = array(
            'id' => (int) ($item['game_id'] ?? 0),
            'title' => (string) ($item['title'] ?? ''),
            'kicker' => (($item['media_type'] ?? 'movie') === 'tv') ? 'Featured Series' : 'Featured Movie',
            'rating' => $rt,
            'year' => $yr,
            'genres' => $gn,
            'description' => (string) ($item['description'] ?? ''),
            'poster' => $poster,
            'trailerId' => (string) $tId,
            'start' => $tStart,
            'speed' => !empty($item['trailer_speed']) ? (float)$item['trailer_speed'] : 1,
            'localTrailer' => $hasLocalTrailer ? $localTrailerPath : '',
            'detailUrl' => 'index.php?action=detail&id=' . (int) ($item['game_id'] ?? 0) . '#reviews',
        );
    }
    $heroMovie = !empty($heroSlides) ? $heroSlides[0] : null;
    $heroCount = count($heroSlides);
?>

<?php if ($heroMovie): ?>
<section class="home-video-hero<?php echo ($heroMovie['trailerId'] !== '' || $heroMovie['localTrailer'] !== '') ? ' has-video' : ''; ?>"
         id="homeVideoHero"
         style="--home-hero-poster: url('<?php echo htmlspecialchars($heroMovie['poster']); ?>')"
         data-hero-slides="<?php echo htmlspecialchars(json_encode($heroSlides, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"
         aria-labelledby="featuredMovieTitle">
    <iframe class="home-video-hero-youtube"
            id="homeHeroYoutubeFrame"
            src="<?php echo $heroMovie['trailerId'] !== '' ? ('https://www.youtube-nocookie.com/embed/' . htmlspecialchars($heroMovie['trailerId']) . '?autoplay=1&mute=1&loop=1&playlist=' . htmlspecialchars($heroMovie['trailerId']) . '&controls=0&playsinline=1&rel=0&showinfo=0&iv_load_policy=3&modestbranding=1&disablekb=1&enablejsapi=1' . ($heroMovie['start'] > 0 ? ('&start=' . (int)$heroMovie['start']) : '')) : 'about:blank'; ?>"
            <?php echo $heroMovie['trailerId'] === '' ? 'hidden ' : ''; ?>title=""
            aria-hidden="true"
            tabindex="-1"
            allow="autoplay; encrypted-media"
            referrerpolicy="strict-origin-when-cross-origin"></iframe>
    <?php if ($heroMovie['trailerId'] === '' && $heroMovie['localTrailer'] !== ''): ?>
        <video class="home-video-hero-media" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
            <source src="<?php echo htmlspecialchars($heroMovie['localTrailer']); ?>" type="video/mp4">
        </video>
    <?php endif; ?>
    <div class="home-video-hero-overlay" aria-hidden="true"></div>
    <div class="container home-video-hero-content" id="homeHeroContent">
        <h1 class="home-video-hero-title" id="featuredMovieTitle"><?php echo htmlspecialchars($heroMovie['title']); ?></h1>
        <p class="home-video-hero-meta" id="homeHeroMeta">
            <span class="home-video-hero-rating"><i class="fas fa-star" aria-hidden="true"></i> <span id="homeHeroRatingValue"><?php echo htmlspecialchars($heroMovie['rating']); ?></span>/5</span>
            <span id="homeHeroYearValue"<?php echo $heroMovie['year'] === '' ? ' hidden' : ''; ?>><?php echo htmlspecialchars($heroMovie['year']); ?></span>
            <span id="homeHeroGenresValue"><?php echo htmlspecialchars($heroMovie['genres']); ?></span>
        </p>
        <p class="home-video-hero-description" id="homeHeroDescription"><?php echo htmlspecialchars($heroMovie['description']); ?></p>
        <div class="home-video-hero-actions">
            <a href="<?php echo htmlspecialchars($heroMovie['detailUrl']); ?>" class="btn btn-primary" id="homeHeroAction">See Reviews</a>
        </div>
    </div>

    <?php if ($heroCount > 1): ?>
    <div class="container home-hero-controls">
        <div class="home-hero-controls-top">
            <div class="home-hero-slide-caption">
                <span class="home-hero-slide-counter" id="homeHeroCounter">01 / <?php echo str_pad((string) $heroCount, 2, '0', STR_PAD_LEFT); ?></span>
                <span class="home-hero-slide-name" id="homeHeroActiveName"><?php echo htmlspecialchars($heroMovie['title']); ?></span>
            </div>
            <div class="home-hero-arrows">
                <button type="button" class="home-hero-arrow" data-hero-prev aria-label="Previous featured movie">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="home-hero-arrow" data-hero-next aria-label="Next featured movie">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="home-hero-progress" style="--hero-slides: <?php echo (int) $heroCount; ?>" role="tablist" aria-label="Featured movies showcase">
            <?php foreach ($heroSlides as $sIdx => $slide): ?>
                <button type="button"
                        class="home-hero-progress-seg<?php echo $sIdx === 0 ? ' is-active' : ''; ?>"
                        role="tab"
                        aria-selected="<?php echo $sIdx === 0 ? 'true' : 'false'; ?>"
                        aria-label="Show <?php echo htmlspecialchars($slide['title']); ?>"
                        title="<?php echo htmlspecialchars($slide['title']); ?>"
                        data-hero-seg="<?php echo (int) $sIdx; ?>">
                    <span class="home-hero-progress-track">
                        <span class="home-hero-progress-fill"></span>
                    </span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="section">
    <div class="section-head">
        <h2 class="section-title">Featured Movies</h2>
        <a href="index.php?action=games" class="btn btn-ghost btn-sm">View all</a>
    </div>
    <div class="game-grid">
        <?php foreach ($featured_movies as $game): ?>
            <?php include 'templates/game_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($latest_reviews)): ?>
<section class="section">
    <div class="section-head">
        <h2 class="section-title">Latest Community Reviews</h2>
        <a href="index.php?action=discover" class="btn btn-ghost btn-sm">Explore More</a>
    </div>
    <div class="home-reviews-grid">
        <?php foreach ($latest_reviews as $rev): ?>
            <?php
                $rawText = (string) ($rev['content'] ?? '');
                $excerpt = function_exists('mb_substr')
                    ? (mb_strlen($rawText) > 155 ? mb_substr($rawText, 0, 152) . '...' : $rawText)
                    : (strlen($rawText) > 155 ? substr($rawText, 0, 152) . '...' : $rawText);
            ?>
            <article class="home-review-card">
                <a class="home-review-poster" href="index.php?action=detail&amp;id=<?php echo (int) $rev['movie_id']; ?>#reviews">
                    <img src="<?php echo htmlspecialchars($rev['movie_image']); ?>" alt="<?php echo htmlspecialchars($rev['movie_title']); ?>">
                </a>
                <div class="home-review-body">
                    <div class="home-review-top">
                        <a class="home-review-movie" href="index.php?action=detail&amp;id=<?php echo (int) $rev['movie_id']; ?>#reviews"><?php echo htmlspecialchars($rev['movie_title']); ?></a>
                        <span class="home-review-score">&#9733; <?php echo (int) $rev['rating']; ?>/5</span>
                    </div>
                    <h3 class="home-review-title"><?php echo htmlspecialchars($rev['title']); ?></h3>
                    <?php if (!empty($rev['spoiler'])): ?>
                        <p class="home-review-spoiler-note"><i class="fas fa-eye-slash" aria-hidden="true"></i> Spoiler warning &middot; <a href="index.php?action=detail&amp;id=<?php echo (int) $rev['movie_id']; ?>#reviews">Read review</a></p>
                    <?php else: ?>
                        <p class="home-review-excerpt"><?php echo htmlspecialchars($excerpt); ?></p>
                    <?php endif; ?>
                    <div class="home-review-meta">
                        <span>@<?php echo htmlspecialchars($rev['username']); ?></span>
                        <span><?php echo htmlspecialchars($rev['date']); ?></span>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="section-head">
        <h2 class="section-title">Why MovieReview?</h2>
    </div>
    <div class="feature-grid">
        <div class="feature-card">
            <span class="feature-icon"><i class="fas fa-film" aria-hidden="true"></i></span>
            <h3>Curated Reviews</h3>
            <p>Deep-dive movie reviews with ratings, watch statuses and spoiler warnings.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon"><i class="fas fa-star" aria-hidden="true"></i></span>
            <h3>Rate &amp; Rank</h3>
            <p>Rate movies from 1 to 5 stars and explore rating distributions.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon"><i class="fas fa-compass" aria-hidden="true"></i></span>
            <h3>Discover</h3>
            <p>Find your next favorite film through popular, recent and highly-rated picks.</p>
        </div>
    </div>
</section>

<?php include 'templates/footer.php'; ?>

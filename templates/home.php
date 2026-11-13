<?php include 'templates/header.php'; ?>
<?php
    // The current schema has poster images, but no trailer or runtime fields.
    // A local trailer is optional; without one the poster remains the visual fallback.
    $heroMovie = !empty($home_hero_movie) ? $home_hero_movie : (!empty($featured_movies) ? $featured_movies[0] : null);
    $trailerIds = array(
        'Pulp Fiction' => 's7EdQ4FqbhY', 'The Dark Knight' => 'EXeTwQWrcwY',
        'Inception' => 'YoHD9XEInc0', 'Interstellar' => 'zSWdZVtXT7E',
        'The Godfather' => 'UaVTIH8mujA', 'The Matrix' => 'vKQi3bBA1y8',
        'Train to Busan' => '4qm59Rcq1Fw',
    );
    if ($heroMovie) {
        $heroPoster = $heroMovie['image_path'] ?: 'assets/img/placeholder.svg';
        $trailerKey = trim(preg_replace('/[^a-z0-9]+/i', '_', strtolower($heroMovie['title'])), '_');
        $backgroundTrailer = 'uploads/trailers/' . $trailerKey . '.mp4';
        $hasBackgroundTrailer = is_file(__DIR__ . '/../' . $backgroundTrailer);
        $trailerId = $trailerIds[$heroMovie['title']] ?? '';
        $backgroundEmbedId = $trailerId;
        $releaseYear = !empty($heroMovie['release_date']) ? date('Y', strtotime($heroMovie['release_date'])) : '';
        $genres = !empty($heroMovie['genres']) ? implode(', ', $heroMovie['genres']) : 'Genre unavailable';
        $ratingOutOfFive = isset($heroMovie['rating']) ? number_format((float) $heroMovie['rating'], 1) : '—';
    }
?>

<?php if ($heroMovie): ?>
<section class="home-video-hero<?php echo ($backgroundEmbedId || $hasBackgroundTrailer) ? ' has-video' : ''; ?>" style="--home-hero-poster: url('<?php echo htmlspecialchars($heroPoster); ?>')" aria-labelledby="featuredMovieTitle">
    <?php if ($backgroundEmbedId): ?>
        <iframe class="home-video-hero-youtube" src="https://www.youtube-nocookie.com/embed/<?php echo htmlspecialchars($backgroundEmbedId); ?>?autoplay=1&mute=1&loop=1&playlist=<?php echo htmlspecialchars($backgroundEmbedId); ?>&controls=0&playsinline=1&rel=0&showinfo=0&iv_load_policy=3&modestbranding=1&disablekb=1" title="" aria-hidden="true" tabindex="-1" allow="autoplay; encrypted-media" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    <?php elseif ($hasBackgroundTrailer): ?>
        <video class="home-video-hero-media" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
            <source src="<?php echo htmlspecialchars($backgroundTrailer); ?>" type="video/mp4">
        </video>
    <?php endif; ?>
    <div class="home-video-hero-overlay" aria-hidden="true"></div>
    <div class="container home-video-hero-content">
        <span class="home-video-hero-kicker">Featured Movie</span>
        <h1 class="home-video-hero-title" id="featuredMovieTitle"><?php echo htmlspecialchars($heroMovie['title']); ?></h1>
        <p class="home-video-hero-meta">
            <span class="home-video-hero-rating"><i class="fas fa-star" aria-hidden="true"></i> <?php echo htmlspecialchars($ratingOutOfFive); ?>/5</span>
            <?php if ($releaseYear): ?><span><?php echo htmlspecialchars($releaseYear); ?></span><?php endif; ?>
            <span><?php echo htmlspecialchars($genres); ?></span>
        </p>
        <p class="home-video-hero-description"><?php echo htmlspecialchars($heroMovie['description']); ?></p>
        <div class="home-video-hero-actions"><a href="index.php?action=detail&amp;id=<?php echo (int) $heroMovie['game_id']; ?>#reviews" class="btn btn-primary">See Reviews</a></div>
        <?php if (!$backgroundEmbedId && !$hasBackgroundTrailer): ?><p class="home-video-hero-note">Poster preview is shown while a background trailer is unavailable.</p><?php endif; ?>
    </div>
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

<section class="section">
    <div class="section-head">
        <h2 class="section-title">Why MovieReview?</h2>
    </div>
    <div class="feature-grid">
        <div class="feature-card">
            <span class="feature-icon">&#127918;</span>
            <h3>Curated Reviews</h3>
            <p>Deep-dive movie reviews with ratings, watch statuses and spoiler warnings.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">&#9733;</span>
            <h3>Rate &amp; Rank</h3>
            <p>Rate movies from 1 to 5 stars and explore rating distributions.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">&#127918;</span>
            <h3>Discover</h3>
            <p>Find your next favorite film through popular, recent and highly-rated picks.</p>
        </div>
    </div>
</section>

<?php include 'templates/footer.php'; ?>

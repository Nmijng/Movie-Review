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

    // =========================================================================
    // DATA PREPARATION FOR MAGAZINE HOME LAYOUT (MATCHING MOCKUP)
    // GUARANTEES ZERO REPEATED / DUPLICATE MOVIES ACROSS ALL SECTIONS
    // =========================================================================
    $allCatalog = !empty($allGames) ? $allGames : (!empty($featured_movies) ? $featured_movies : array());
    $usedMovieIds = array();

    // Helper to pick unique movies without any duplicates
    $pickUnique = function($preferredTitles, $count = 1) use (&$allCatalog, &$usedMovieIds) {
        if (!is_array($preferredTitles)) $preferredTitles = array($preferredTitles);
        $results = array();
        
        // 1. Try preferred titles first
        foreach ($preferredTitles as $t) {
            if (count($results) >= $count) break;
            foreach ($allCatalog as $g) {
                if (!in_array($g['game_id'], $usedMovieIds) && strcasecmp(trim($g['title']), trim($t)) === 0) {
                    $results[] = $g;
                    $usedMovieIds[] = $g['game_id'];
                    break;
                }
            }
        }
        
        // 2. If more items needed, take remaining unused from catalog
        if (count($results) < $count) {
            foreach ($allCatalog as $g) {
                if (count($results) >= $count) break;
                if (!in_array($g['game_id'], $usedMovieIds)) {
                    $results[] = $g;
                    $usedMovieIds[] = $g['game_id'];
                }
            }
        }
        
        return $count === 1 ? ($results[0] ?? null) : $results;
    };

    // 1. Top Rated Movies (5 portrait items)
    $topRatedPool = $allCatalog;
    usort($topRatedPool, function($a, $b) {
        return ((float)($b['rating'] ?? 0) <=> (float)($a['rating'] ?? 0));
    });
    $topRated5 = array();
    foreach ($topRatedPool as $g) {
        if (count($topRated5) >= 5) break;
        $topRated5[] = $g;
        $usedMovieIds[] = $g['game_id'];
    }

    // 2. Explore All Movies (1 large lead + 4 grid cards)
    $exploreLead = $pickUnique(array('Omniscient Reader: The Prophecy', 'Interstellar'));
    $explore4 = $pickUnique(array('Squid Game', 'Attack on Titan', 'The Glory', 'Crash Landing on You', 'Moving'), 4);

    // 3. Spotlight Showcase Carousel (4 slides matching user mockup layout)
    $spotlightSlides = $pickUnique(array('The Dark Knight', 'Parasite', 'The Godfather', 'Inception'), 4);
    if (!is_array($spotlightSlides)) {
        $spotlightSlides = $spotlightSlides ? array($spotlightSlides) : array();
    }

    // 4. Two-Tier Grid (2 Large cards + 4 Compact cards)
    $twoTierLarge = $pickUnique(array('Weak Hero: Class 1', 'Hope', 'The Last of Us', 'Breaking Bad'), 2);
    $twoTierCompact = $pickUnique(array('The King\'s Warden', 'Project Y', 'Dark Nuns', 'Yadang: The Snitch', 'Colony', 'Wall to Wall'), 4);

    // 5. Featured Premiere (1 premiere movie + 4 distinct clip movies)
    $silentNightMovie = $pickUnique(array('Train to Busan', 'All of Us Are Dead', 'Dark'));
    $premiereClips = $pickUnique(array('All of Us Are Dead', 'Death Note', 'Jurassic Park', 'Stranger Things'), 4);

    // 6. Visual Stories (4 vertical portrait cards of real actors)
    $storyActors = array();
    if (!empty($actorsData['actors'])) {
        foreach ($actorsData['actors'] as $actItem) {
            if (!empty($actItem['image']) && file_exists($actItem['image'])) {
                $storyActors[] = $actItem;
                if (count($storyActors) >= 4) break;
            }
        }
    }
    // Fallback if not enough photo actors
    if (count($storyActors) < 4) {
        $storyActors = array_slice($actorsData['actors'] ?? array(), 0, 4);
    }
?>

<style>
/* ==========================================================================
   MAGAZINE HOME LAYOUT STYLES (MATCHING USER SCREENSHOT EXACTLY)
   ========================================================================== */

/* Hero Banner seamlessly fading down behind Top Rated Movies */
.home-video-hero {
    min-height: 540px !important;
    max-height: 640px !important;
    height: 600px !important;
    padding-top: 50px !important;
}

.home-video-hero-content {
    padding-top: 16px !important;
    padding-bottom: 138px !important;
    max-width: 650px !important;
}

.home-video-hero-title {
    font-size: clamp(1.9rem, 3.4vw, 2.65rem) !important;
    margin-bottom: 8px !important;
}

.home-video-hero-description {
    font-size: 14px !important;
    line-height: 1.5 !important;
    margin-bottom: 16px !important;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.home-hero-controls {
    bottom: 122px !important;
}

.home-magazine-content {
    position: relative;
    z-index: 4;
    margin-top: -112px;
    padding: 12px 0 80px;
    background: linear-gradient(180deg, transparent 0px, rgba(13, 17, 23, 0.72) 56px, #0d1117 135px);
    color: #f0f6fc;
}

.home-mag-section {
    margin-bottom: 54px;
}

.home-mag-heading {
    font-size: 22px;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 14px 0;
    letter-spacing: -0.01em;
}

.home-mag-heading-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #ffffff;
    text-decoration: none;
    transition: color 0.2s ease;
}

.home-mag-heading-link i {
    font-size: 16px;
    transition: transform 0.2s ease;
}

.home-mag-heading-link:hover {
    color: var(--accent);
}

.home-mag-heading-link:hover i {
    transform: translateX(3px);
}

@media (max-width: 640px) {
    .home-video-hero {
        min-height: 500px !important;
        height: 520px !important;
    }
    .home-video-hero-content {
        padding-bottom: 120px !important;
    }
    .home-hero-controls {
        bottom: 86px !important;
    }
    .home-magazine-content {
        margin-top: -72px;
        background: linear-gradient(180deg, transparent 0px, rgba(13, 17, 23, 0.8) 44px, #0d1117 100px);
    }
}

.home-mag-subtitle {
    font-size: 13px;
    color: #8b949e;
    margin: 0 0 20px 0;
}

/* SECTION 1: Top Rated Movies (5 Portrait Cards Row) */
.mag-top-rated-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 18px;
}

@media (max-width: 992px) {
    .mag-top-rated-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
}

@media (max-width: 560px) {
    .mag-top-rated-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
}

.mag-top-card {
    display: flex;
    flex-direction: column;
    text-decoration: none !important;
    transition: transform 0.25s ease;
}

.mag-top-card:hover {
    transform: translateY(-5px);
}

.mag-top-poster-box {
    position: relative;
    width: 100%;
    aspect-ratio: 2 / 3;
    border-radius: 12px;
    overflow: hidden;
    background: #161b22;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);
    margin-bottom: 10px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.mag-top-poster {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}

.mag-top-card:hover .mag-top-poster {
    transform: scale(1.05);
}

.mag-top-rating-badge {
    position: absolute;
    bottom: 8px;
    right: 8px;
    background: rgba(13, 17, 23, 0.85);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #f0f6fc;
    font-size: 12px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.mag-top-rating-badge i {
    color: #facc15;
    font-size: 11px;
}

.mag-top-title {
    font-size: 14px;
    font-weight: 700;
    color: #ffffff !important;
    margin: 0;
    line-height: 1.35;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* SECTION 2: Explore All Movies (Asymmetric Bento Grid) */
.mag-explore-bento {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    gap: 20px;
    background: #161b22;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 20px;
}

@media (max-width: 900px) {
    .mag-explore-bento {
        grid-template-columns: 1fr;
    }
}

.mag-bento-left {
    display: flex;
    flex-direction: column;
    text-decoration: none !important;
}

.mag-bento-left-img-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 12px;
    overflow: hidden;
    background: #0d1117;
    margin-bottom: 14px;
}

.mag-bento-left-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}

.mag-bento-left:hover .mag-bento-left-img {
    transform: scale(1.04);
}

.mag-bento-left-title {
    font-size: 18px;
    font-weight: 700;
    color: #ffffff !important;
    margin: 0 0 4px 0;
}

.mag-bento-left-genre {
    font-size: 13px;
    color: #8b949e;
    margin: 0 0 6px 0;
}

.mag-bento-left-cast {
    font-size: 12px;
    color: #9ba7b4;
    margin: 0 0 10px 0;
    line-height: 1.4;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.mag-bento-left-rating {
    font-size: 13px;
    font-weight: 700;
    color: #facc15;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.mag-bento-right-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

@media (max-width: 500px) {
    .mag-bento-right-grid {
        grid-template-columns: 1fr;
    }
}

.mag-bento-card {
    display: flex;
    flex-direction: column;
    text-decoration: none !important;
    transition: transform 0.2s ease;
}

.mag-bento-card:hover {
    transform: translateY(-3px);
}

.mag-bento-card-media {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 10px;
    overflow: hidden;
    background: #0d1117;
    margin-bottom: 8px;
}

.mag-bento-card-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.mag-bento-card-rating {
    position: absolute;
    bottom: 6px;
    left: 6px;
    background: rgba(13, 17, 23, 0.85);
    backdrop-filter: blur(4px);
    color: #f0f6fc;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 3px;
}

.mag-bento-card-rating i {
    color: #facc15;
    font-size: 10px;
}

.mag-bento-card-title {
    font-size: 13px;
    font-weight: 700;
    color: #ffffff !important;
    margin: 0 0 2px 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.mag-bento-card-genre {
    font-size: 11px;
    color: #8b949e;
    margin: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* SECTION 3: Spotlight Carousel (3-Column Showcase matching user layout) */
.mag-spotlight-section {
    margin-bottom: 36px;
}

.mag-spotlight-showcase {
    background: #141922;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 18px;
    padding: 24px 28px 30px;
    position: relative;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45);
}

/* Centered Navigation Dots at Top */
.mag-spotlight-nav {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
}

.mag-spotlight-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: transparent;
    border: 2px solid rgba(255, 255, 255, 0.35);
    cursor: pointer;
    padding: 0;
    transition: all 0.25s ease;
    outline: none;
}

.mag-spotlight-dot:hover {
    border-color: rgba(255, 255, 255, 0.85);
    transform: scale(1.15);
}

.mag-spotlight-dot.is-active {
    background: var(--accent);
    border-color: var(--accent);
    box-shadow: 0 0 12px var(--accent-glow);
    transform: scale(1.1);
}

/* Slides Container */
.mag-spotlight-slides {
    position: relative;
    width: 100%;
}

.mag-spotlight-slide {
    display: none;
    grid-template-columns: 240px minmax(280px, 1.2fr) minmax(380px, 1.8fr);
    gap: 28px;
    align-items: center;
    animation: magSlideFadeIn 0.35s ease-out;
}

.mag-spotlight-slide.is-active {
    display: grid;
}

@keyframes magSlideFadeIn {
    from {
        opacity: 1;
        transform: translateY(4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Column 1: Poster */
.mag-spotlight-poster-col {
    width: 100%;
}

.mag-spotlight-poster-wrap {
    display: block;
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 5;
    border-radius: 12px;
    overflow: hidden;
    background: #0d1117;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.55);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}

.mag-spotlight-poster-wrap:hover {
    transform: scale(1.025);
    box-shadow: 0 16px 36px var(--accent-glow);
    border-color: rgba(232, 62, 120, 0.5);
}

.mag-spotlight-poster-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Column 2: Information */
.mag-spotlight-info-col {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.mag-spotlight-title {
    font-size: 26px;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 10px 0;
    line-height: 1.25;
}

.mag-spotlight-title a {
    color: #ffffff;
    text-decoration: none;
    transition: color 0.2s;
}

.mag-spotlight-title a:hover {
    color: var(--accent);
}

.mag-spotlight-rating-wrap {
    margin-bottom: 14px;
}

.mag-spotlight-stars {
    color: #facc15;
    font-size: 15px;
    letter-spacing: 2px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 3px;
}

.mag-spotlight-score {
    font-size: 18px;
    font-weight: 700;
    color: #ffffff;
}

.mag-spotlight-desc {
    font-size: 13.5px;
    line-height: 1.6;
    color: #94a3b8;
    margin-bottom: 18px;
}

.mag-spotlight-desc p {
    margin: 0 0 10px 0;
}

.mag-spotlight-desc p:last-child {
    margin-bottom: 0;
}

.mag-spotlight-action-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #21262d;
    border: 1px solid #30363d;
    border-radius: 8px;
    padding: 10px 18px;
    color: #f0f6fc;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    width: fit-content;
    transition: all 0.2s ease;
}

.mag-spotlight-action-link:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #ffffff;
    box-shadow: 0 4px 15px var(--accent-glow);
    transform: translateY(-1px);
}

/* Column 3: Video Player / Preview */
.mag-spotlight-video-col {
    width: 100%;
}

.mag-spotlight-player-box {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 14px;
    overflow: hidden;
    background: #080c12;
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.6);
}

.mag-spotlight-player-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.mag-spotlight-player-box:hover .mag-spotlight-player-thumb {
    transform: scale(1.02);
}

.mag-spotlight-player-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.3);
    transition: background 0.25s ease;
}

.mag-spotlight-player-box:hover .mag-spotlight-player-overlay {
    background: rgba(0, 0, 0, 0.15);
}

.mag-spotlight-play-trigger {
    width: 66px;
    height: 66px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(6px);
    border: 2px solid rgba(255, 255, 255, 0.9);
    color: #ffffff;
    font-size: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-left: 4px;
    cursor: pointer;
    transition: all 0.25s ease;
    outline: none;
}

.mag-spotlight-play-trigger:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #ffffff;
    transform: scale(1.14);
    box-shadow: 0 0 25px var(--accent-glow);
}

.mag-spotlight-iframe-view {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: none;
}

.mag-spotlight-close-video {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.75);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 16px;
    z-index: 10;
    transition: background 0.2s;
}

.mag-spotlight-close-video:hover {
    background: var(--accent);
    border-color: var(--accent);
}

/* Responsive Media Queries */
@media (max-width: 1080px) {
    .mag-spotlight-slide {
        grid-template-columns: 200px 1fr 1.3fr;
        gap: 20px;
    }
    .mag-spotlight-title {
        font-size: 22px;
    }
}

@media (max-width: 900px) {
    .mag-spotlight-slide {
        grid-template-columns: 1fr;
        gap: 22px;
    }
    .mag-spotlight-poster-col {
        max-width: 220px;
        margin: 0 auto;
    }
    .mag-spotlight-info-col {
        text-align: center;
        align-items: center;
    }
    .mag-spotlight-stars {
        justify-content: center;
    }
}

/* SECTION 4: Two-Tier Grid (2 Large + 4 Compact) */
.mag-twotier-top {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}

@media (max-width: 680px) {
    .mag-twotier-top {
        grid-template-columns: 1fr;
    }
}

.mag-large-card {
    display: flex;
    flex-direction: column;
    text-decoration: none !important;
    transition: transform 0.2s ease;
}

.mag-large-card:hover {
    transform: translateY(-4px);
}

.mag-large-card-media {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 12px;
    overflow: hidden;
    background: #161b22;
    margin-bottom: 8px;
    border: 1px solid rgba(232, 62, 120, 0.22);
    box-shadow: 0 4px 14px rgba(0,0,0,0.3);
    transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
}

.mag-large-card:hover .mag-large-card-media {
    border-color: var(--accent);
    box-shadow: 0 10px 24px rgba(232, 62, 120, 0.35);
}

.mag-large-card-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.mag-large-card:hover .mag-large-card-media img {
    transform: scale(1.04);
}

.mag-large-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #ffffff !important;
    margin: 0;
    transition: color 0.2s ease;
}

.mag-large-card:hover .mag-large-card-title {
    color: var(--accent) !important;
}

.mag-twotier-bottom {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

@media (max-width: 860px) {
    .mag-twotier-bottom {
        grid-template-columns: repeat(2, 1fr);
    }
}

.mag-compact-box-card {
    display: flex;
    flex-direction: column;
    border-radius: 12px;
    overflow: hidden;
    background: linear-gradient(180deg, #161b22 0%, #0e141c 100%);
    border: 1px solid rgba(232, 62, 120, 0.25);
    color: #f0f6fc;
    text-decoration: none !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.mag-compact-box-card:hover {
    transform: translateY(-4px);
    border-color: var(--accent);
    box-shadow: 0 8px 24px rgba(232, 62, 120, 0.35);
}

.mag-compact-media {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #0d1117;
}

.mag-compact-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.mag-compact-box-card:hover .mag-compact-media img {
    transform: scale(1.05);
}

.mag-compact-info {
    padding: 10px 12px 12px;
    display: flex;
    flex-direction: column;
    background: transparent;
}

.mag-compact-title {
    font-size: 13px;
    font-weight: 700;
    color: #ffffff !important;
    margin: 0 0 3px 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    transition: color 0.2s ease;
}

.mag-compact-box-card:hover .mag-compact-title {
    color: var(--accent) !important;
}

.mag-compact-genre {
    font-size: 11px;
    color: var(--accent);
    font-weight: 600;
    margin: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* SECTION 5: Featured Premiere Clip Showcase (Silent Night Style) */
.mag-premiere-box {
    background: linear-gradient(145deg, #161b22 0%, #0e1622 100%);
    border: 1px solid rgba(232, 62, 120, 0.3);
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.5), 0 0 1px rgba(232, 62, 120, 0.35);
}

.mag-premiere-top {
    display: grid;
    grid-template-columns: 1fr 1.3fr;
    gap: 24px;
    margin-bottom: 20px;
    align-items: center;
}

@media (max-width: 768px) {
    .mag-premiere-top {
        grid-template-columns: 1fr;
    }
}

.mag-premiere-info {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
}

.mag-premiere-title {
    font-size: clamp(20px, 2.4vw, 28px);
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 8px 0;
    line-height: 1.2;
    word-break: break-word;
}

.mag-premiere-genre {
    font-size: 13px;
    font-weight: 700;
    color: var(--accent);
    margin: 0 0 10px 0;
}

.mag-premiere-desc {
    font-size: 13px;
    color: #94a3b8;
    line-height: 1.55;
    margin: 0 0 14px 0;
    word-break: break-word;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

.mag-premiere-rating {
    font-size: 13px;
    font-weight: 700;
    color: #facc15;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.mag-premiere-banner-wrap {
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 12px;
    overflow: hidden;
    background: #0d1117;
    border: 1px solid rgba(232, 62, 120, 0.25);
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.mag-premiere-banner-wrap:hover {
    border-color: var(--accent);
    box-shadow: 0 8px 24px rgba(232, 62, 120, 0.35);
}

.mag-premiere-banner-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.mag-premiere-banner-wrap:hover img {
    transform: scale(1.03);
}

.mag-premiere-clips-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}

@media (max-width: 600px) {
    .mag-premiere-clips-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

.mag-clip-tile {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 8px;
    overflow: hidden;
    background: #0d1117;
    text-decoration: none;
    border: 1px solid rgba(232, 62, 120, 0.22);
    display: block;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.mag-clip-tile:hover {
    transform: translateY(-3px);
    border-color: var(--accent) !important;
    box-shadow: 0 6px 20px rgba(232, 62, 120, 0.4);
}

.mag-clip-tile img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    opacity: 0.88;
    transition: transform 0.25s ease, opacity 0.2s ease;
}

.mag-clip-tile:hover img {
    opacity: 1;
    transform: scale(1.05);
}

.mag-clip-tile-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.05) 0%, rgba(0,0,0,0.85) 100%);
    display: flex;
    align-items: flex-end;
    padding: 8px 10px;
    box-sizing: border-box;
    pointer-events: none;
}

.mag-clip-tile-label {
    position: relative;
    font-size: 11.5px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.25;
    text-shadow: 0 1px 3px rgba(0,0,0,0.9);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    width: 100%;
}

/* SECTION 6: Visual Stories (4 Vertical Cards) */
.mag-stories-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}

@media (max-width: 860px) {
    .mag-stories-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
}

.mag-story-card {
    position: relative;
    aspect-ratio: 9 / 15;
    border-radius: 14px;
    overflow: hidden;
    background: #161b22;
    text-decoration: none !important;
    border: 1px solid rgba(232, 62, 120, 0.28);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.45), 0 0 1px rgba(232, 62, 120, 0.3);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

.mag-story-card:hover {
    transform: translateY(-6px);
    border-color: var(--accent) !important;
    box-shadow: 0 14px 34px rgba(0, 0, 0, 0.65), 0 0 22px rgba(232, 62, 120, 0.45);
}

.mag-story-card-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 20%;
    display: block;
    transition: transform 0.35s ease;
}

.mag-story-card:hover .mag-story-card-photo {
    transform: scale(1.05);
}

.mag-story-icon-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(232, 62, 120, 0.9);
    backdrop-filter: blur(4px);
    color: #ffffff;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    box-shadow: 0 2px 8px rgba(232, 62, 120, 0.45);
}

.mag-story-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0) 40%, rgba(13, 17, 23, 0.7) 70%, rgba(13, 17, 23, 0.98) 100%);
}

.mag-story-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 14px 12px;
    z-index: 2;
}

.mag-story-title {
    font-size: 13px;
    font-weight: 700;
    color: #ffffff !important;
    margin: 0 0 6px 0;
    line-height: 1.35;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    transition: color 0.2s ease;
}

.mag-story-card:hover .mag-story-title {
    color: var(--accent) !important;
}

.mag-story-tag {
    font-size: 10.5px;
    font-weight: 800;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}
</style>

<?php if ($heroMovie): ?>
<section class="home-video-hero<?php echo ($heroMovie['trailerId'] !== '' || $heroMovie['localTrailer'] !== '') ? ' has-video' : ''; ?>"
         id="homeVideoHero"
         style="--home-hero-poster: url('<?php echo htmlspecialchars($heroMovie['poster']); ?>')"
         data-hero-slides="<?php echo htmlspecialchars(json_encode($heroSlides, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"
         aria-labelledby="featuredMovieTitle">
    <iframe class="home-video-hero-youtube"
            id="homeHeroYoutubeFrame"
            src="<?php echo $heroMovie['trailerId'] !== '' ? ('https://www.youtube-nocookie.com/embed/' . htmlspecialchars($heroMovie['trailerId']) . '?autoplay=1&mute=1&loop=1&playlist=' . htmlspecialchars($heroMovie['trailerId']) . '&controls=0&playsinline=1&rel=0&showinfo=0&iv_load_policy=3&modestbranding=1&disablekb=1&enablejsapi=1' . ($heroMovie['start'] > 0 ? ('&start=' . (int)$heroMovie['start']) : '')) : 'about:blank'; ?>"
            <?php echo $heroMovie['trailerId'] === '' ? 'hidden ' : ''; ?>title="Featured movie background trailer"
            inert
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
        <div class="home-hero-controls-bar">
            <span class="sr-only">
                <span id="homeHeroCounter">01 / <?php echo str_pad((string) $heroCount, 2, '0', STR_PAD_LEFT); ?></span>
                <span id="homeHeroActiveName"><?php echo htmlspecialchars($heroMovie['title']); ?></span>
            </span>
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
            <div class="home-hero-arrows">
                <button type="button" class="home-hero-arrow" data-hero-prev aria-label="Previous featured movie">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="home-hero-arrow" data-hero-next aria-label="Next featured movie">
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<!-- =========================================================================
     HOME CONTENT SECTIONS (MATCHING MOCKUP LAYOUT WITH EXISTING MOVIES)
     ========================================================================= -->
<div class="home-magazine-content">
    <div class="container">

        <!-- SECTION 1: Top Rated Movies (5 Portrait Cards Row) -->
        <section class="home-mag-section">
            <h2 class="home-mag-heading">
                <a href="index.php?action=movies&amp;sort=rating" class="home-mag-heading-link">
                    Top Rated Movies <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </a>
            </h2>
            <div class="mag-top-rated-grid">
                <?php foreach ($topRated5 as $topM): ?>
                    <?php
                        $mPoster = !empty($topM['image_path']) ? $topM['image_path'] : 'assets/img/placeholder.svg';
                        $mUrl = 'index.php?action=detail&id=' . (int)$topM['game_id'];
                    ?>
                    <a href="<?php echo htmlspecialchars($mUrl); ?>" class="mag-top-card" title="<?php echo htmlspecialchars($topM['title']); ?>">
                        <div class="mag-top-poster-box">
                            <img src="<?php echo htmlspecialchars($mPoster); ?>" alt="<?php echo htmlspecialchars($topM['title']); ?>" class="mag-top-poster" loading="lazy">
                            <span class="mag-top-rating-badge">
                                <i class="fa-solid fa-star"></i> <?php echo number_format((float)($topM['rating'] ?? 0), 1); ?>
                            </span>
                        </div>
                        <h3 class="mag-top-title"><?php echo htmlspecialchars($topM['title']); ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- SECTION 2: Explore All Movies (Bento Grid: 1 Large Left + 4 Right) -->
        <?php if ($exploreLead): ?>
        <section class="home-mag-section">
            <h2 class="home-mag-heading">Explore all movies</h2>
            <p class="home-mag-subtitle">Dive into the cinematic delights of our curated catalog</p>

            <div class="mag-explore-bento">
                <!-- Left Large Lead Card -->
                <?php
                    $leadPoster = !empty($exploreLead['image_path']) ? $exploreLead['image_path'] : 'assets/img/placeholder.svg';
                    $leadUrl = 'index.php?action=detail&id=' . (int)$exploreLead['game_id'];
                    $leadGenres = !empty($exploreLead['genres']) ? implode(' | ', $exploreLead['genres']) : 'Cinema';
                    $leadCast = !empty($exploreLead['cast']) ? implode(', ', array_slice(array_column($exploreLead['cast'], 'name'), 0, 4)) : '';
                ?>
                <a href="<?php echo htmlspecialchars($leadUrl); ?>" class="mag-bento-left">
                    <div class="mag-bento-left-img-wrap">
                        <img src="<?php echo htmlspecialchars($leadPoster); ?>" alt="<?php echo htmlspecialchars($exploreLead['title']); ?>" class="mag-bento-left-img" loading="lazy">
                    </div>
                    <h3 class="mag-bento-left-title"><?php echo htmlspecialchars($exploreLead['title']); ?></h3>
                    <p class="mag-bento-left-genre"><?php echo htmlspecialchars($leadGenres); ?></p>
                    <?php if ($leadCast !== ''): ?>
                        <p class="mag-bento-left-cast"><?php echo htmlspecialchars($leadCast); ?></p>
                    <?php endif; ?>
                    <span class="mag-bento-left-rating">
                        <i class="fa-solid fa-star"></i> <?php echo number_format((float)($exploreLead['rating'] ?? 0), 1); ?>
                    </span>
                </a>

                <!-- Right 2x2 Grid -->
                <div class="mag-bento-right-grid">
                    <?php foreach ($explore4 as $bCard): ?>
                        <?php if (!$bCard) continue; ?>
                        <?php
                            $bPoster = !empty($bCard['image_path']) ? $bCard['image_path'] : 'assets/img/placeholder.svg';
                            $bUrl = 'index.php?action=detail&id=' . (int)$bCard['game_id'];
                            $bGenre = !empty($bCard['genres']) ? implode(' | ', array_slice($bCard['genres'], 0, 2)) : 'Feature';
                        ?>
                        <a href="<?php echo htmlspecialchars($bUrl); ?>" class="mag-bento-card" title="<?php echo htmlspecialchars($bCard['title']); ?>">
                            <div class="mag-bento-card-media">
                                <img src="<?php echo htmlspecialchars($bPoster); ?>" alt="<?php echo htmlspecialchars($bCard['title']); ?>" loading="lazy">
                                <span class="mag-bento-card-rating">
                                    <i class="fa-solid fa-star"></i> <?php echo number_format((float)($bCard['rating'] ?? 0), 1); ?>
                                </span>
                            </div>
                            <h4 class="mag-bento-card-title"><?php echo htmlspecialchars($bCard['title']); ?></h4>
                            <p class="mag-bento-card-genre"><?php echo htmlspecialchars($bGenre); ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- SECTION 3: Spotlight Carousel (3-Column Layout with Top Navigation Dots) -->
        <?php if (!empty($spotlightSlides)): ?>
        <?php
            // Extended storyline commentary to mirror mockup's two-paragraph structure
            $spotlightExtended = array(
                'The Dark Knight' => array(
                    'p1' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
                    'p2' => 'Directed by Christopher Nolan, the film set modern benchmarks for superhero cinema and earned eight Academy Award nominations, including a historic posthumous Oscar for Heath Ledger.'
                ),
                'Parasite' => array(
                    'p1' => 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan in contemporary Seoul.',
                    'p2' => 'Bong Joon-ho’s masterwork made historic cinema milestones, becoming the first non-English language film in history to win the Academy Award for Best Picture and the Palme d\'Or at Cannes.'
                ),
                'The Godfather' => array(
                    'p1' => 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant youngest son in postwar New York City.',
                    'p2' => 'Francis Ford Coppola’s timeless epic remains universally celebrated as one of the greatest and most influential cinematic achievements in world cinema history.'
                ),
                'Inception' => array(
                    'p1' => 'A skilled thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                    'p2' => 'Featuring mind-bending visual effects and Hans Zimmer\'s iconic orchestral score, this sci-fi thriller captivated global audiences and claimed four Academy Awards.'
                ),
            );
        ?>
        <section class="home-mag-section mag-spotlight-section" id="magSpotlightSection">
            <div class="mag-spotlight-showcase">
                <!-- Centered Navigation Dots at Top -->
                <div class="mag-spotlight-nav" role="tablist" aria-label="Spotlight carousel navigation">
                    <?php foreach ($spotlightSlides as $sIdx => $slide): ?>
                        <button type="button"
                                class="mag-spotlight-dot<?php echo $sIdx === 0 ? ' is-active' : ''; ?>"
                                data-spotlight-target="<?php echo (int)$sIdx; ?>"
                                role="tab"
                                aria-selected="<?php echo $sIdx === 0 ? 'true' : 'false'; ?>"
                                aria-label="Spotlight slide <?php echo ($sIdx + 1) . ': ' . htmlspecialchars($slide['title']); ?>"
                                title="<?php echo htmlspecialchars($slide['title']); ?>"></button>
                    <?php endforeach; ?>
                </div>

                <!-- Carousel Slides -->
                <div class="mag-spotlight-slides">
                    <?php foreach ($spotlightSlides as $sIdx => $slide): ?>
                        <?php
                            $sPoster = !empty($slide['image_path']) ? $slide['image_path'] : 'assets/img/placeholder.svg';
                            $sUrl = 'index.php?action=detail&id=' . (int)$slide['game_id'];
                            $sTrailer = !empty($gameController) && method_exists($gameController, 'getTrailerId')
                                ? $gameController->getTrailerId($slide['title'])
                                : '';
                            $sThumb = ($sTrailer !== '')
                                ? ('https://img.youtube.com/vi/' . htmlspecialchars($sTrailer) . '/hqdefault.jpg')
                                : $sPoster;
                            
                            $sRating = (float)($slide['rating'] ?? 4.5);
                            $ext = $spotlightExtended[$slide['title']] ?? null;
                            $p1 = $ext ? $ext['p1'] : (!empty($slide['description']) ? $slide['description'] : 'An extraordinary cinematic experience featuring compelling performances and visual brilliance.');
                            $p2 = $ext ? $ext['p2'] : 'Widely acclaimed by critics and audiences alike, holding high praise across global entertainment circles.';
                        ?>
                        <div class="mag-spotlight-slide<?php echo $sIdx === 0 ? ' is-active' : ''; ?>"
                             data-spotlight-slide="<?php echo (int)$sIdx; ?>"
                             role="tabpanel"
                             aria-label="<?php echo htmlspecialchars($slide['title']); ?>">
                            
                            <!-- Column 1: Movie Poster -->
                            <div class="mag-spotlight-poster-col">
                                <a href="<?php echo htmlspecialchars($sUrl); ?>" class="mag-spotlight-poster-wrap" title="<?php echo htmlspecialchars($slide['title']); ?>">
                                    <img src="<?php echo htmlspecialchars($sPoster); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?> Poster" class="mag-spotlight-poster-img" loading="lazy">
                                </a>
                            </div>

                            <!-- Column 2: Information & Reviews -->
                            <div class="mag-spotlight-info-col">
                                <h3 class="mag-spotlight-title">
                                    <a href="<?php echo htmlspecialchars($sUrl); ?>"><?php echo htmlspecialchars($slide['title']); ?></a>
                                </h3>
                                
                                <div class="mag-spotlight-rating-wrap">
                                    <div class="mag-spotlight-stars" role="img" aria-label="Rating: <?php echo number_format($sRating, 1); ?> stars">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star-half-stroke"></i>
                                    </div>
                                    <div class="mag-spotlight-score"><?php echo number_format($sRating, 1); ?></div>
                                </div>

                                <div class="mag-spotlight-desc">
                                    <p><?php echo htmlspecialchars($p1); ?></p>
                                    <p><?php echo htmlspecialchars($p2); ?></p>
                                </div>

                                <a href="<?php echo htmlspecialchars($sUrl); ?>#reviews" class="mag-spotlight-action-link">
                                    <span>Read Review</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>

                            <!-- Column 3: Widescreen Video Player Container -->
                            <div class="mag-spotlight-video-col">
                                <div class="mag-spotlight-player-box" id="magSpotlightPlayerBox-<?php echo (int)$sIdx; ?>" data-trailer-id="<?php echo htmlspecialchars($sTrailer); ?>" data-trailer-thumb="<?php echo htmlspecialchars($sThumb); ?>" data-trailer-title="<?php echo htmlspecialchars($slide['title']); ?>">
                                    <img src="<?php echo htmlspecialchars($sThumb); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?> Trailer Preview" class="mag-spotlight-player-thumb" loading="lazy">
                                    <div class="mag-spotlight-player-overlay">
                                        <button type="button"
                                                class="mag-spotlight-play-trigger"
                                                data-spotlight-play="<?php echo (int)$sIdx; ?>"
                                                aria-label="Play trailer for <?php echo htmlspecialchars($slide['title']); ?>">
                                            <i class="fa-solid fa-play"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- SECTION 4: Two-Tier Grid (2 Large + 4 Compact) -->
        <section class="home-mag-section">
            <!-- Tier 1: 2 Large Cards -->
            <div class="mag-twotier-top">
                <?php foreach ($twoTierLarge as $lgItem): ?>
                    <?php if (!$lgItem) continue; ?>
                    <?php
                        $lgPoster = !empty($lgItem['image_path']) ? $lgItem['image_path'] : 'assets/img/placeholder.svg';
                        $lgUrl = 'index.php?action=detail&id=' . (int)$lgItem['game_id'];
                    ?>
                    <a href="<?php echo htmlspecialchars($lgUrl); ?>" class="mag-large-card" title="<?php echo htmlspecialchars($lgItem['title']); ?>">
                        <div class="mag-large-card-media">
                            <img src="<?php echo htmlspecialchars($lgPoster); ?>" alt="<?php echo htmlspecialchars($lgItem['title']); ?>" loading="lazy">
                            <span class="mag-top-rating-badge" style="bottom: 8px; left: 8px; right: auto;">
                                <i class="fa-solid fa-star"></i> <?php echo number_format((float)($lgItem['rating'] ?? 0), 1); ?>
                            </span>
                        </div>
                        <h4 class="mag-large-card-title"><?php echo htmlspecialchars($lgItem['title']); ?></h4>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Tier 2: 4 Compact Cards with White Box info -->
            <div class="mag-twotier-bottom">
                <?php foreach ($twoTierCompact as $cpItem): ?>
                    <?php if (!$cpItem) continue; ?>
                    <?php
                        $cpPoster = !empty($cpItem['image_path']) ? $cpItem['image_path'] : 'assets/img/placeholder.svg';
                        $cpUrl = 'index.php?action=detail&id=' . (int)$cpItem['game_id'];
                        $cpGenre = !empty($cpItem['genres']) ? implode(' | ', array_slice($cpItem['genres'], 0, 2)) : 'Feature';
                    ?>
                    <a href="<?php echo htmlspecialchars($cpUrl); ?>" class="mag-compact-box-card" title="<?php echo htmlspecialchars($cpItem['title']); ?>">
                        <div class="mag-compact-media">
                            <img src="<?php echo htmlspecialchars($cpPoster); ?>" alt="<?php echo htmlspecialchars($cpItem['title']); ?>" loading="lazy">
                            <span class="mag-bento-card-rating">
                                <i class="fa-solid fa-star"></i> <?php echo number_format((float)($cpItem['rating'] ?? 0), 1); ?>
                            </span>
                        </div>
                        <div class="mag-compact-info">
                            <h5 class="mag-compact-title"><?php echo htmlspecialchars($cpItem['title']); ?></h5>
                            <p class="mag-compact-genre"><?php echo htmlspecialchars($cpGenre); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- SECTION 5: Featured Premiere Clip Showcase (Silent Night Style) -->
        <?php if ($silentNightMovie): ?>
        <section class="home-mag-section">
            <?php
                $snPoster = !empty($silentNightMovie['image_path']) ? $silentNightMovie['image_path'] : 'assets/img/placeholder.svg';
                $snUrl = 'index.php?action=detail&id=' . (int)$silentNightMovie['game_id'];
                $snGenres = !empty($silentNightMovie['genres']) ? implode(' | ', $silentNightMovie['genres']) : 'Action | Thriller';
                $snCast = !empty($silentNightMovie['cast']) ? implode(', ', array_slice(array_column($silentNightMovie['cast'], 'name'), 0, 5)) : '';
            ?>
            <div class="mag-premiere-box">
                <div class="mag-premiere-top">
                    <div class="mag-premiere-info">
                        <h3 class="mag-premiere-title"><?php echo htmlspecialchars($silentNightMovie['title']); ?></h3>
                        <p class="mag-premiere-genre"><?php echo htmlspecialchars($snGenres); ?></p>
                        <?php if (!empty($silentNightMovie['description'])): ?>
                            <p class="mag-premiere-desc"><?php echo htmlspecialchars($silentNightMovie['description']); ?></p>
                        <?php elseif ($snCast !== ''): ?>
                            <p class="mag-premiere-desc"><?php echo htmlspecialchars($snCast); ?></p>
                        <?php endif; ?>
                        <span class="mag-premiere-rating">
                            <i class="fa-solid fa-star"></i> <?php echo number_format((float)($silentNightMovie['rating'] ?? 0), 1); ?>
                        </span>
                    </div>

                    <a href="<?php echo htmlspecialchars($snUrl); ?>" class="mag-premiere-banner-wrap" title="<?php echo htmlspecialchars($silentNightMovie['title']); ?>">
                        <img src="<?php echo htmlspecialchars($snPoster); ?>" alt="<?php echo htmlspecialchars($silentNightMovie['title']); ?>" loading="lazy">
                    </a>
                </div>

                <!-- 4 Horizontal Clip Tiles (Each with UNIQUE image from catalog!) -->
                <div class="mag-premiere-clips-grid">
                    <?php
                        $clipLabels = array('Official Trailer', 'Opening Scenes', 'Photos & Stills', 'Behind The Scenes');
                        foreach ($premiereClips as $cIdx => $cMovie):
                            $cPoster = !empty($cMovie['image_path']) ? $cMovie['image_path'] : $snPoster;
                            $cUrl = 'index.php?action=detail&id=' . (int)$cMovie['game_id'];
                            $cLabel = $clipLabels[$cIdx] ?? 'Exclusive Clip';
                    ?>
                        <a href="<?php echo htmlspecialchars($cUrl); ?>" class="mag-clip-tile" title="<?php echo htmlspecialchars($cMovie['title']); ?> - <?php echo htmlspecialchars($cLabel); ?>">
                            <img src="<?php echo htmlspecialchars($cPoster); ?>" alt="<?php echo htmlspecialchars($cLabel); ?>" loading="lazy">
                            <div class="mag-clip-tile-overlay">
                                <span class="mag-clip-tile-label">
                                    <?php if ($cIdx === 0): ?><i class="fa-solid fa-play" style="margin-right: 4px; color: var(--accent);"></i><?php endif; ?>
                                    <?php echo htmlspecialchars($cLabel); ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- SECTION 6: Visual Stories (4 Vertical Cards) -->
        <?php if (!empty($storyActors)): ?>
        <section class="home-mag-section">
            <h2 class="home-mag-heading">Visual Stories</h2>
            <div class="mag-stories-grid">
                <?php foreach ($storyActors as $sIdx => $storyAct): ?>
                    <?php
                        $sImg = !empty($storyAct['image']) ? $storyAct['image'] : 'assets/img/placeholder.svg';
                        $sUrl = 'index.php?action=actor&name=' . urlencode($storyAct['name']);
                        $tag = ($sIdx % 2 === 0) ? 'ENTERTAINMENT' : 'CINEMA STAR';
                    ?>
                    <a href="<?php echo htmlspecialchars($sUrl); ?>" class="mag-story-card" title="View <?php echo htmlspecialchars($storyAct['name']); ?>'s stories">
                        <span class="mag-story-icon-badge" aria-hidden="true"><i class="fa-solid fa-clone"></i></span>
                        <img src="<?php echo htmlspecialchars($sImg); ?>" alt="<?php echo htmlspecialchars($storyAct['name']); ?>" class="mag-story-card-photo" loading="lazy">
                        <div class="mag-story-scrim"></div>
                        <div class="mag-story-content">
                            <h3 class="mag-story-title"><?php echo htmlspecialchars($storyAct['name']); ?> in catalog favorites</h3>
                            <span class="mag-story-tag"><?php echo htmlspecialchars($tag); ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

    </div>
</div>

<script>
(function() {
    var showcase = document.getElementById('magSpotlightSection');
    if (!showcase) return;

    var dots = showcase.querySelectorAll('.mag-spotlight-dot');
    var slides = showcase.querySelectorAll('.mag-spotlight-slide');
    if (!dots.length || !slides.length) return;

    var currentIndex = 0;
    var autoPlayTimer = null;
    var isVideoPlaying = false;

    // Reset video player box back to poster thumbnail
    function resetPlayer(slideEl) {
        var box = slideEl.querySelector('.mag-spotlight-player-box');
        if (!box) return;
        var thumb = box.getAttribute('data-trailer-thumb');
        var title = box.getAttribute('data-trailer-title') || '';
        var sIdx = slideEl.getAttribute('data-spotlight-slide');

        box.innerHTML = '<img src="' + thumb + '" alt="' + title + ' Trailer Preview" class="mag-spotlight-player-thumb" loading="lazy">' +
            '<div class="mag-spotlight-player-overlay">' +
                '<button type="button" class="mag-spotlight-play-trigger" data-spotlight-play="' + sIdx + '" aria-label="Play trailer for ' + title + '">' +
                    '<i class="fa-solid fa-play"></i>' +
                '</button>' +
            '</div>';
    }

    // Switch to target slide index
    function goToSlide(targetIndex) {
        if (targetIndex < 0 || targetIndex >= slides.length) return;

        // Reset video on current slide if playing
        resetPlayer(slides[currentIndex]);
        isVideoPlaying = false;

        // Update dots
        dots.forEach(function(dot, idx) {
            var active = (idx === targetIndex);
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        // Update slides
        slides.forEach(function(slide, idx) {
            slide.classList.toggle('is-active', idx === targetIndex);
        });

        currentIndex = targetIndex;
    }

    // Dot click events
    dots.forEach(function(dot) {
        dot.addEventListener('click', function(e) {
            e.preventDefault();
            var target = parseInt(this.getAttribute('data-spotlight-target'), 10);
            goToSlide(target);
            restartAutoPlay();
        });
    });

    // Delegated play trigger handler
    showcase.addEventListener('click', function(e) {
        var playBtn = e.target.closest('.mag-spotlight-play-trigger');
        if (playBtn) {
            e.preventDefault();
            var box = playBtn.closest('.mag-spotlight-player-box');
            if (!box) return;
            var trailerId = box.getAttribute('data-trailer-id');
            if (!trailerId) {
                // If no trailer, navigate to detail page
                var link = box.closest('.mag-spotlight-slide').querySelector('.mag-spotlight-title a');
                if (link) window.location.href = link.href;
                return;
            }

            isVideoPlaying = true;
            stopAutoPlay();

            box.innerHTML = '<iframe class="mag-spotlight-iframe-view" src="https://www.youtube-nocookie.com/embed/' + encodeURIComponent(trailerId) + '?autoplay=1&rel=0" frameborder="0" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>' +
                '<button type="button" class="mag-spotlight-close-video" title="Close trailer" aria-label="Close trailer">&times;</button>';
            return;
        }

        var closeBtn = e.target.closest('.mag-spotlight-close-video');
        if (closeBtn) {
            e.preventDefault();
            var activeSlide = slides[currentIndex];
            if (activeSlide) {
                resetPlayer(activeSlide);
                isVideoPlaying = false;
                restartAutoPlay();
            }
        }
    });

    // Auto-rotation timer
    function startAutoPlay() {
        if (autoPlayTimer) clearInterval(autoPlayTimer);
        autoPlayTimer = setInterval(function() {
            if (!isVideoPlaying) {
                var next = (currentIndex + 1) % slides.length;
                goToSlide(next);
            }
        }, 7000);
    }

    function stopAutoPlay() {
        if (autoPlayTimer) {
            clearInterval(autoPlayTimer);
            autoPlayTimer = null;
        }
    }

    function restartAutoPlay() {
        stopAutoPlay();
        startAutoPlay();
    }

    // Pause on mouse hover
    showcase.addEventListener('mouseenter', function() {
        stopAutoPlay();
    });

    showcase.addEventListener('mouseleave', function() {
        if (!isVideoPlaying) {
            startAutoPlay();
        }
    });

    // Start auto-rotation
    startAutoPlay();
})();
</script>

<?php include 'templates/footer.php'; ?>

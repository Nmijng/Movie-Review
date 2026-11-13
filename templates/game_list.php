<?php include 'templates/header.php'; ?>

<?php
$activeSearch = isset($result['search']) ? trim((string)$result['search']) : '';
$activeGenre = isset($result['genre']) ? trim((string)$result['genre']) : '';
$activePlatform = isset($result['platform']) ? trim((string)$result['platform']) : '';
$activeSort = isset($result['sort']) ? trim((string)$result['sort']) : 'rating';
$activeView = isset($result['view']) && $result['view'] === 'list' ? 'list' : 'grid';
$hasActiveFilters = ($activeSearch !== '' || $activeGenre !== '' || $activePlatform !== '');

$sortLabels = array(
    'rating' => 'Highest Rated',
    'mostReviewed' => 'Most Reviewed',
    'recent' => 'Recently Added',
    'alpha' => 'Alphabetical (A–Z)',
);
?>

<!-- Movies Catalogue Hero -->
<section class="page-hero movies-catalogue-hero">
    <div class="discover-hero-backdrop" aria-hidden="true"></div>
    <div class="container movies-hero-inner">
        <div class="discover-hero-badge">
            <span class="discover-pulse"></span>
            <i class="fa-solid fa-clapperboard"></i>
            <span>Official Cinema Catalogue</span>
        </div>
        <h1 class="page-hero-title movies-hero-title">All Movie Reviews</h1>
        <p class="page-hero-sub movies-hero-sub">
            Discover acclaimed movies, explore audience star ratings, filter by genre or age certification, and read verified reviews from movie lovers worldwide.
        </p>

        <div class="hero-stats movies-stats-row">
            <div class="hero-stat movies-stat-card">
                <span class="movies-stat-icon"><i class="fa-solid fa-film"></i></span>
                <div class="movies-stat-text">
                    <span class="hero-stat-num"><?php echo (int)$result['total_games']; ?></span>
                    <span class="hero-stat-label">Total Movies</span>
                </div>
            </div>
            <div class="hero-stat movies-stat-card">
                <span class="movies-stat-icon gold"><i class="fa-solid fa-star"></i></span>
                <div class="movies-stat-text">
                    <span class="hero-stat-num"><?php echo number_format((int)$result['total_reviews']); ?></span>
                    <span class="hero-stat-label">Total Reviews</span>
                </div>
            </div>
            <div class="hero-stat movies-stat-card">
                <span class="movies-stat-icon cyan"><i class="fa-solid fa-users"></i></span>
                <div class="movies-stat-text">
                    <span class="hero-stat-num">128K</span>
                    <span class="hero-stat-label">Active Critics</span>
                </div>
            </div>
        </div>

        <!-- Quick Genre Filter Pills -->
        <div class="movies-genre-ribbon" role="navigation" aria-label="Quick genre filter">
            <?php
                $allGenreParams = array(
                    'action' => 'games',
                    'search' => $activeSearch,
                    'platform' => $activePlatform,
                    'sort' => $activeSort,
                    'view' => $activeView,
                );
                $allGenreUrl = 'index.php?' . http_build_query(array_filter($allGenreParams, function ($v) { return $v !== '' && $v !== null; }));
            ?>
            <a href="<?php echo htmlspecialchars($allGenreUrl); ?>" class="movies-genre-pill <?php echo $activeGenre === '' ? 'active' : ''; ?>">
                <i class="fa-solid fa-border-all"></i> All Genres
            </a>
            <?php foreach ($result['genres'] as $g): ?>
                <?php
                    $gParams = array(
                        'action' => 'games',
                        'genre' => $g,
                        'search' => $activeSearch,
                        'platform' => $activePlatform,
                        'sort' => $activeSort,
                        'view' => $activeView,
                    );
                    $gUrl = 'index.php?' . http_build_query(array_filter($gParams, function ($v) { return $v !== '' && $v !== null; }));
                    $isCurrentGenre = (strcasecmp($activeGenre, $g) === 0);
                ?>
                <a href="<?php echo htmlspecialchars($gUrl); ?>" class="movies-genre-pill <?php echo $isCurrentGenre ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($g); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Filter & Search Toolbar -->
<section class="toolbar movies-toolbar-wrap">
    <form class="toolbar-form movies-toolbar-form" action="index.php" method="get">
        <div class="toolbar-row movies-toolbar-row">
            <input type="hidden" name="action" value="games">
            <input type="hidden" name="view" value="<?php echo htmlspecialchars($activeView); ?>">

            <div class="movies-filter-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="search" placeholder="Filter by title or tagline..." value="<?php echo htmlspecialchars($activeSearch); ?>" aria-label="Search movies by title">
            </div>

            <div class="movies-select-group">
                <label class="movies-select-wrap">
                    <i class="fa-solid fa-masks-theater" aria-hidden="true"></i>
                    <select name="genre" class="select" aria-label="Filter by genre">
                        <option value="">All Genres</option>
                        <?php foreach ($result['genres'] as $g): ?>
                            <option value="<?php echo htmlspecialchars($g); ?>" <?php echo ($activeGenre === $g) ? 'selected' : ''; ?>><?php echo htmlspecialchars($g); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="movies-select-wrap">
                    <i class="fa-solid fa-certificate" aria-hidden="true"></i>
                    <select name="platform" class="select" aria-label="Filter by age rating">
                        <option value="">All Age Ratings</option>
                        <?php foreach ($result['platforms'] as $p): ?>
                            <option value="<?php echo htmlspecialchars($p); ?>" <?php echo ($activePlatform === $p) ? 'selected' : ''; ?>>Rated <?php echo htmlspecialchars($p); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="movies-select-wrap">
                    <i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i>
                    <select name="sort" class="select" aria-label="Sort movies">
                        <option value="rating" <?php echo ($activeSort === 'rating') ? 'selected' : ''; ?>>Highest Rated</option>
                        <option value="mostReviewed" <?php echo ($activeSort === 'mostReviewed') ? 'selected' : ''; ?>>Most Reviewed</option>
                        <option value="recent" <?php echo ($activeSort === 'recent') ? 'selected' : ''; ?>>Recently Added</option>
                        <option value="alpha" <?php echo ($activeSort === 'alpha') ? 'selected' : ''; ?>>Alphabetical</option>
                    </select>
                </label>
            </div>

            <div class="movies-toolbar-actions">
                <button type="submit" class="btn btn-primary filter-submit">
                    <i class="fa-solid fa-sliders" style="margin-right: 6px;"></i> Apply Filters
                </button>
                <?php if ($hasActiveFilters): ?>
                    <a href="index.php?action=games&amp;view=<?php echo urlencode($activeView); ?>" class="btn btn-ghost btn-sm movies-reset-btn">
                        <i class="fa-solid fa-rotate-left" style="margin-right: 5px;"></i> Reset
                    </a>
                <?php endif; ?>
                <?php
                    $queryParams = $_GET;
                    $queryParams['action'] = 'games';
                    $gridParams = array_merge($queryParams, array('view' => 'grid'));
                    $listParams = array_merge($queryParams, array('view' => 'list'));
                    $gridUrl = 'index.php?' . http_build_query($gridParams);
                    $listUrl = 'index.php?' . http_build_query($listParams);
                ?>
                <div class="view-toggle movies-view-toggle" role="group" aria-label="View mode">
                    <a href="<?php echo htmlspecialchars($gridUrl); ?>" class="view-btn <?php echo ($activeView === 'grid') ? 'active' : ''; ?>" aria-label="Grid view" title="Grid View">
                        <i class="fa-solid fa-grip"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($listUrl); ?>" class="view-btn <?php echo ($activeView === 'list') ? 'active' : ''; ?>" aria-label="List view" title="List View">
                        <i class="fa-solid fa-list"></i>
                    </a>
                </div>
            </div>
        </div>
    </form>

    <!-- Results Status Bar -->
    <div class="movies-results-meta">
        <div class="movies-results-count">
            <span>Showing <strong><?php echo count($result['games']); ?></strong> of <strong><?php echo (int)$result['total_games']; ?></strong> movies</span>
            <span class="movies-meta-sep">•</span>
            <span>Sorted by <strong><?php echo htmlspecialchars($sortLabels[$activeSort] ?? 'Highest Rated'); ?></strong></span>
        </div>
        <?php if ($hasActiveFilters): ?>
            <div class="movies-active-chips">
                <?php if ($activeGenre !== ''): ?>
                    <span class="movies-active-chip"><i class="fa-solid fa-tag"></i> Genre: <?php echo htmlspecialchars($activeGenre); ?></span>
                <?php endif; ?>
                <?php if ($activePlatform !== ''): ?>
                    <span class="movies-active-chip"><i class="fa-solid fa-shield-halved"></i> Rated: <?php echo htmlspecialchars($activePlatform); ?></span>
                <?php endif; ?>
                <?php if ($activeSearch !== ''): ?>
                    <span class="movies-active-chip"><i class="fa-solid fa-magnifying-glass"></i> "<?php echo htmlspecialchars($activeSearch); ?>"</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Movies Catalogue Listing -->
<section class="section movies-catalogue-section">
    <div class="container">
        <?php if (empty($result['games'])): ?>
            <div class="empty-state movies-empty-state">
                <div class="movies-empty-icon"><i class="fa-solid fa-film"></i></div>
                <h2>No movies found</h2>
                <p>Try adjusting your search keywords or clearing your active genre and rating filters.</p>
                <a href="index.php?action=games" class="btn btn-primary" style="margin-top: 12px;">Show All Movies</a>
            </div>
        <?php elseif ($activeView === 'list'): ?>
            <div class="game-list movies-list-view">
                <?php foreach ($result['games'] as $game): ?>
                    <?php include 'templates/game_row.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="game-grid movies-catalogue-grid">
                <?php foreach ($result['games'] as $game): ?>
                    <?php include 'templates/game_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($result['total_pages'] > 1): ?>
        <nav class="pagination movies-pagination" aria-label="Pagination">
            <?php
            $pageBase = array(
                'action' => 'games',
                'search' => $result['search'],
                'genre' => $result['genre'],
                'platform' => $result['platform'],
                'sort' => $result['sort'],
                'view' => $result['view'],
            );
            $pageQs = http_build_query(array_filter($pageBase, function ($v) { return $v !== '' && $v !== null; }));
            $pageUrl = 'index.php?' . $pageQs;
            $prevUrl = ($result['page'] <= 1) ? null : $pageUrl . '&page=' . max(1, $result['page'] - 1);
            $nextUrl = ($result['page'] >= $result['total_pages']) ? null : $pageUrl . '&page=' . min($result['total_pages'], $result['page'] + 1);
            ?>
            <?php if ($prevUrl): ?>
                <a href="<?php echo htmlspecialchars($prevUrl); ?>" class="page-btn page-nav-btn <?php echo ($result['page'] <= 1) ? 'disabled' : ''; ?>">
                    <i class="fa-solid fa-chevron-left"></i> <span>Previous</span>
                </a>
            <?php else: ?>
                <span class="page-btn page-nav-btn disabled"><i class="fa-solid fa-chevron-left"></i> <span>Previous</span></span>
            <?php endif; ?>
            <?php foreach ($result['pages'] as $p): ?>
                <?php $pInt = (int)$p; ?>
                <?php if ($pInt === (int)$result['page']): ?>
                    <span class="page-btn active" aria-current="page"><?php echo $pInt; ?></span>
                <?php else: ?>
                    <a href="<?php echo htmlspecialchars($pageUrl . '&page=' . $pInt); ?>" class="page-btn"><?php echo $pInt; ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if ($nextUrl): ?>
                <a href="<?php echo htmlspecialchars($nextUrl); ?>" class="page-btn page-nav-btn <?php echo ($result['page'] >= $result['total_pages']) ? 'disabled' : ''; ?>">
                    <span>Next</span> <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php else: ?>
                <span class="page-btn page-nav-btn disabled"><span>Next</span> <i class="fa-solid fa-chevron-right"></i></span>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php include 'templates/footer.php'; ?>

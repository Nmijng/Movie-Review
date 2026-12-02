    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="index.php?action=home" class="logo">
                    <span class="logo-icon" aria-hidden="true"><i class="fas fa-film"></i></span>
                    <span class="logo-text">Movie<em>Review</em></span>
                </a>
                <p class="footer-desc">Discover movies, explore ratings, and read reviews from movie lovers around the world.</p>
            </div>
            <div class="footer-col">
                <h2 class="footer-col-title">Explore</h2>
                <a href="index.php?action=home">Home</a>
                <a href="index.php?action=discover">Discover</a>
                <a href="index.php?action=movies">Movies</a>
                <a href="index.php?action=discover#browse-genres">Genres</a>
            </div>
            <div class="footer-col">
                <h2 class="footer-col-title">Community</h2>
                <a href="index.php?action=contact">Contact</a>
                <a href="index.php?action=contact">Support</a>
                <a href="index.php?action=contact">Feedback</a>
            </div>
            <div class="footer-col">
                <h2 class="footer-col-title">Popular</h2>
                <a href="index.php?action=movies&sort=rating">Top Rated</a>
                <a href="index.php?action=movies&sort=mostReviewed">Most Reviewed</a>
                <a href="index.php?action=movies&sort=recent">New Releases</a>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container footer-bottom-row">
                <p>&copy; <span id="footerYear">2026</span> MovieReview. All rights reserved.</p>
                <button type="button" class="footer-cookie-link" id="openCookieSettingsBtn">
                    <i class="fas fa-cookie-bite" aria-hidden="true"></i> Cookie Settings
                </button>
            </div>
        </div>
    </footer>

    <?php
        $mrCookieState = null;
        if (!empty($_COOKIE['mr_cookie_consent'])) {
            $mrCookieDecoded = json_decode((string) $_COOKIE['mr_cookie_consent'], true);
            if (is_array($mrCookieDecoded) && isset($mrCookieDecoded['essential'])) {
                $mrCookieState = $mrCookieDecoded;
            }
        }
        $mrHasConsent = $mrCookieState !== null;
        $mrPrefChecked = !empty($mrCookieState['preferences']);
        $mrAnalyticsChecked = !empty($mrCookieState['analytics']);
    ?>

    <!-- Cookie Consent Banner -->
    <div class="cookie-banner" id="cookieBanner" role="dialog" aria-label="Cookie consent" <?php echo $mrHasConsent ? 'hidden' : ''; ?>
           data-cookie-has-consent="<?php echo $mrHasConsent ? '1' : '0'; ?>"
           data-cookie-pref="<?php echo $mrPrefChecked ? '1' : '0'; ?>"
           data-cookie-analytics="<?php echo $mrAnalyticsChecked ? '1' : '0'; ?>">
        <div class="cookie-banner-inner">
            <div class="cookie-banner-text">
                <h2><i class="fas fa-cookie-bite" aria-hidden="true"></i> We use cookies</h2>
                <p>MovieReview uses essential cookies for login security and optional cookies to remember your display preferences and recently viewed movies.</p>
            </div>
            <div class="cookie-banner-actions">
                <button type="button" class="btn btn-ghost btn-sm" id="cookieCustomizeBtn">Customize</button>
                <button type="button" class="btn btn-dark btn-sm" id="cookieRejectBtn">Reject Non-Essential</button>
                <button type="button" class="btn btn-primary btn-sm" id="cookieAcceptBtn">Accept All</button>
            </div>
        </div>
    </div>

    <!-- Cookie Preferences Modal -->
    <div class="cookie-modal-backdrop" id="cookieModal" role="dialog" aria-modal="true" aria-labelledby="cookieModalTitle" hidden>
        <div class="cookie-modal">
            <div class="cookie-modal-head">
                <h2 id="cookieModalTitle"><i class="fas fa-shield-halved" aria-hidden="true"></i> Cookie Preferences</h2>
                <button type="button" class="cookie-modal-close" id="cookieModalClose" aria-label="Close cookie preferences">&times;</button>
            </div>
            <p class="cookie-modal-intro">Manage which cookies MovieReview may store on your browser. Your choice is saved for 180 days and recorded in our consent log.</p>

            <div class="cookie-category">
                <div class="cookie-category-info">
                    <strong>Essential Cookies <span class="cookie-badge-req">Always Active</span></strong>
                    <p>Required for sign-in sessions (<code>PHPSESSID</code>), security tokens, and saving your cookie choice.</p>
                </div>
                <label class="cookie-switch is-locked" aria-label="Essential cookies always active">
                    <input type="checkbox" checked disabled>
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-category">
                <div class="cookie-category-info">
                    <strong>Preference Cookies</strong>
                    <p>Remembers your preferred catalog layout (<code>Grid</code> / <code>List</code>) and sort order on the Movies page.</p>
                </div>
                <label class="cookie-switch" for="cookiePrefToggle">
                    <input type="checkbox" id="cookiePrefToggle" <?php echo $mrPrefChecked ? 'checked' : ''; ?>>
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-category">
                <div class="cookie-category-info">
                    <strong>Analytics &amp; History Cookies</strong>
                    <p>Remembers up to 5 recently viewed movies on your browser so you can pick up where you left off.</p>
                </div>
                <label class="cookie-switch" for="cookieAnalyticsToggle">
                    <input type="checkbox" id="cookieAnalyticsToggle" <?php echo $mrAnalyticsChecked ? 'checked' : ''; ?>>
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-modal-actions">
                <button type="button" class="btn btn-dark btn-sm" id="cookieModalRejectBtn">Reject Non-Essential</button>
                <button type="button" class="btn btn-ghost btn-sm" id="cookieModalSaveBtn">Save Preferences</button>
                <button type="button" class="btn btn-primary btn-sm" id="cookieModalAcceptBtn">Accept All</button>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js?v=<?php echo @filemtime(__DIR__ . '/../assets/js/main.js') ?: time(); ?>"></script>
</body>
</html>

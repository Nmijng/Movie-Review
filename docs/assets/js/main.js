// MovieReview - main.js
document.addEventListener('DOMContentLoaded', function () {
    // Subtle frosted-glass refraction shift on scroll
    var siteHeader = document.getElementById('siteHeader');
    if (siteHeader) {
        var syncHeaderScroll = function () {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        syncHeaderScroll();
        window.addEventListener('scroll', syncHeaderScroll, { passive: true });
    }

    // Light / Dark theme toggle (persisted in localStorage; optional cookie sync when preference cookies accepted)
    var themeToggleBtn = document.getElementById('themeToggleBtn');
    if (themeToggleBtn) {
        var applyThemeUi = function (theme) {
            var isLight = theme === 'light';
            document.documentElement.setAttribute('data-theme', isLight ? 'light' : 'dark');
            themeToggleBtn.setAttribute('aria-pressed', isLight ? 'true' : 'false');
            themeToggleBtn.setAttribute('aria-label', isLight ? 'Switch to dark mode' : 'Switch to light mode');
            themeToggleBtn.setAttribute('title', isLight ? 'Switch to dark mode' : 'Switch to light mode');
            var icon = themeToggleBtn.querySelector('i');
            if (icon) {
                icon.className = isLight ? 'fa-solid fa-moon' : 'fa-solid fa-sun';
            }
        };
        var initialTheme = 'dark';
        try {
            var savedTheme = localStorage.getItem('mr_theme');
            if (savedTheme === 'light' || savedTheme === 'dark') { initialTheme = savedTheme; }
        } catch (e) {}
        applyThemeUi(initialTheme);

        themeToggleBtn.addEventListener('click', function () {
            var current = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            var next = current === 'light' ? 'dark' : 'light';
            applyThemeUi(next);
            try { localStorage.setItem('mr_theme', next); } catch (e) {}
            var bannerEl = document.getElementById('cookieBanner');
            if (bannerEl && bannerEl.getAttribute('data-cookie-pref') === '1') {
                document.cookie = 'mr_pref_theme=' + next + '; path=/; max-age=15552000; SameSite=Lax';
            }
        });
    }

    // Home trailer: do not load the player until the visitor selects Play Trailer.
    var trailerModal = document.getElementById('homeTrailerModal');
    var trailerFrame = document.getElementById('homeTrailerFrame');
    var trailerTitle = document.getElementById('homeTrailerTitle');
    var closeTrailer = function () {
        if (!trailerModal) { return; }
        trailerModal.classList.remove('is-open');
        trailerModal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('trailer-open');
        if (trailerFrame) { trailerFrame.src = ''; }
    };
    document.querySelectorAll('.home-video-play').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!trailerModal || !trailerFrame || !button.dataset.trailerId) { return; }
            trailerFrame.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(button.dataset.trailerId) + '?autoplay=1&mute=1&playsinline=1&rel=0';
            if (trailerTitle) { trailerTitle.textContent = button.dataset.trailerTitle + ' trailer'; }
            trailerModal.classList.add('is-open');
            trailerModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('trailer-open');
        });
    });
    if (trailerModal) {
        trailerModal.querySelectorAll('[data-trailer-close]').forEach(function (control) { control.addEventListener('click', closeTrailer); });
        document.addEventListener('keydown', function (event) { if (event.key === 'Escape' && trailerModal.classList.contains('is-open')) { closeTrailer(); } });
    }
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.home-video-hero-media').forEach(function (video) { video.pause(); });
    }

    // Smooth page transitions for internal navigation. Hash links and forms are excluded.
    document.body.classList.add('page-ready');
    document.querySelectorAll('a[href]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (event.defaultPrevented) { return; }
            var href = link.getAttribute('href') || '';
            var isInternal = href.indexOf('index.php') !== -1 || href.charAt(0) === '/';
            var isHash = href.charAt(0) === '#';
            var isNewTab = link.target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey;
            if (!isInternal || isHash || isNewTab || link.classList.contains('disabled')) { return; }
            event.preventDefault();
            document.body.classList.add('page-leaving');
            window.setTimeout(function () { window.location.href = href; }, 180);
        });
    });

    // Mobile navigation toggle
    var navToggle = document.getElementById('navToggle');
    var navMenu = document.getElementById('navMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = navMenu.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        // Close mobile menu when clicking any nav link
        navMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navMenu.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function (e) {
            if (navMenu.classList.contains('open')) {
                if (!navMenu.contains(e.target) && !navToggle.contains(e.target)) {
                    navMenu.classList.remove('open');
                    navToggle.setAttribute('aria-expanded', 'false');
                }
            }
        });

        // Close on escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && navMenu.classList.contains('open')) {
                navMenu.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Reset state on viewport resize back to desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth > 1024 && navMenu.classList.contains('open')) {
                navMenu.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Genre & Admin dropdown toggles (navbar)
    var navGenresBtn = document.getElementById('navGenresBtn');
    var navGenresItem = navGenresBtn ? navGenresBtn.closest('.nav-genres-item') : null;
    var navAdminBtn = document.getElementById('navAdminBtn');
    var navAdminItem = navAdminBtn ? navAdminBtn.closest('.nav-admin-item') : null;

    if (navGenresBtn && navGenresItem) {
        navGenresBtn.addEventListener('click', function (event) {
            event.preventDefault();
            if (navAdminItem && navAdminItem.classList.contains('open')) {
                navAdminItem.classList.remove('open');
                if (navAdminBtn) { navAdminBtn.setAttribute('aria-expanded', 'false'); }
            }
            var isOpen = navGenresItem.classList.toggle('open');
            navGenresBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
    if (navAdminBtn && navAdminItem) {
        navAdminBtn.addEventListener('click', function (event) {
            event.preventDefault();
            if (navGenresItem && navGenresItem.classList.contains('open')) {
                navGenresItem.classList.remove('open');
                if (navGenresBtn) { navGenresBtn.setAttribute('aria-expanded', 'false'); }
            }
            var isOpen = navAdminItem.classList.toggle('open');
            navAdminBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Close genre & admin dropdowns when clicking outside or pressing Escape
    document.addEventListener('click', function (event) {
        if (navGenresItem && navGenresItem.classList.contains('open') && !navGenresItem.contains(event.target)) {
            navGenresItem.classList.remove('open');
            if (navGenresBtn) { navGenresBtn.setAttribute('aria-expanded', 'false'); }
        }
        if (navAdminItem && navAdminItem.classList.contains('open') && !navAdminItem.contains(event.target)) {
            navAdminItem.classList.remove('open');
            if (navAdminBtn) { navAdminBtn.setAttribute('aria-expanded', 'false'); }
        }
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (navGenresItem && navGenresItem.classList.contains('open')) {
                navGenresItem.classList.remove('open');
                if (navGenresBtn) { navGenresBtn.setAttribute('aria-expanded', 'false'); }
            }
            if (navAdminItem && navAdminItem.classList.contains('open')) {
                navAdminItem.classList.remove('open');
                if (navAdminBtn) { navAdminBtn.setAttribute('aria-expanded', 'false'); }
            }
        }
    });

    // User Notification Bell dropdown & Mark-all-read
    var navBellWrap = document.getElementById('navBellWrap');
    var navBellBtn = document.getElementById('navBellBtn');
    var navBellMarkRead = document.getElementById('navBellMarkRead');
    if (navBellWrap && navBellBtn) {
        navBellBtn.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            var isOpen = navBellWrap.classList.toggle('open');
            navBellBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', function (event) {
            if (navBellWrap.classList.contains('open') && !navBellWrap.contains(event.target)) {
                navBellWrap.classList.remove('open');
                navBellBtn.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && navBellWrap.classList.contains('open')) {
                navBellWrap.classList.remove('open');
                navBellBtn.setAttribute('aria-expanded', 'false');
            }
        });
        if (navBellMarkRead) {
            navBellMarkRead.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                fetch('index.php?action=markNotificationsRead', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin'
                }).then(function (res) { return res.json(); }).then(function (data) {
                    if (data && data.ok) {
                        var badge = document.getElementById('navBellBadge');
                        if (badge) { badge.remove(); }
                        navBellWrap.querySelectorAll('.nav-bell-item.is-unread').forEach(function (el) {
                            el.classList.remove('is-unread');
                        });
                        navBellMarkRead.remove();
                    }
                }).catch(function () {});
            });
        }
    }

    // Submit movie filters immediately when a select value changes.
    var filterForm = document.querySelector('.toolbar-form');
    if (filterForm) {
        filterForm.querySelectorAll('select').forEach(function (select) {
            select.addEventListener('change', function () {
                filterForm.submit();
            });
        });
    }

    // Top 10 Fanned Arc Showcase Carousels (independent per section: Movies & TV Shows).
    document.querySelectorAll('[data-arc-carousel]').forEach(function (carousel) {
        var section = carousel.closest('.arc-top10-section') || carousel.parentElement;
        var viewport = carousel.querySelector('[data-arc-viewport]');
        var cards = Array.prototype.slice.call(carousel.querySelectorAll('[data-arc-card]'));
        var dotsContainer = carousel.querySelector('[data-arc-dots]');
        var rangeBadge = section ? section.querySelector('[data-arc-range]') : null;
        var fanRankEl = carousel.querySelector('[data-fan-rank]');
        var fanTitleEl = carousel.querySelector('[data-fan-title]');
        var fanRatingEl = carousel.querySelector('[data-fan-rating]');
        var fanGenreEl = carousel.querySelector('[data-fan-genre]');
        var fanReviewsEl = carousel.querySelector('[data-fan-reviews]');
        var prevButtons = [];
        var nextButtons = [];

        if (section) {
            section.querySelectorAll('[data-arc-prev], [data-arc-prev-side]').forEach(function (btn) {
                prevButtons.push(btn);
            });
            section.querySelectorAll('[data-arc-next], [data-arc-next-side]').forEach(function (btn) {
                nextButtons.push(btn);
            });
        }

        if (!viewport || cards.length === 0) { return; }

        var totalCards = cards.length;
        var activeIndex = 0;
        var hoveredCard = null;
        var touchStartX = null;
        var touchStartY = null;

        var getResponsiveFanConfig = function () {
            var w = window.innerWidth;
            if (w >= 1120) {
                return { cardW: 256, maxSide: 2, x1: 218, x2: 404, y1: 18, y2: 52, rot1: 7.5, rot2: 14.5 };
            }
            if (w >= 900) {
                return { cardW: 224, maxSide: 2, x1: 184, x2: 336, y1: 16, y2: 44, rot1: 7.5, rot2: 14 };
            }
            if (w >= 680) {
                return { cardW: 204, maxSide: 2, x1: 150, x2: 268, y1: 14, y2: 38, rot1: 7, rot2: 13 };
            }
            if (w >= 480) {
                return { cardW: 188, maxSide: 1, x1: 138, x2: 220, y1: 14, y2: 34, rot1: 8, rot2: 14 };
            }
            return { cardW: 164, maxSide: 1, x1: 104, x2: 175, y1: 12, y2: 28, rot1: 8, rot2: 14 };
        };

        // Shortest signed circular distance from activeIndex
        var getSignedOffset = function (idx, center) {
            var diff = idx - center;
            var half = Math.floor(totalCards / 2);
            if (diff > half) { diff -= totalCards; }
            if (diff < -half) { diff += totalCards; }
            return diff;
        };

        var buildDots = function () {
            if (!dotsContainer) { return; }
            dotsContainer.innerHTML = '';
            for (var i = 0; i < totalCards; i++) {
                (function (itemIdx) {
                    var dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'arc-dot-btn' + (itemIdx === activeIndex ? ' is-active' : '');
                    dot.setAttribute('aria-label', 'Show rank #' + (itemIdx + 1));
                    dot.addEventListener('click', function () {
                        goTo(itemIdx);
                    });
                    dotsContainer.appendChild(dot);
                })(i);
            }
        };

        var updateSpotlightMeta = function (card) {
            if (!card) { return; }
            if (fanRankEl) { fanRankEl.textContent = '#' + (card.dataset.rank || '1'); }
            if (fanTitleEl) {
                fanTitleEl.textContent = card.dataset.title || '';
                if (card.dataset.url) {
                    fanTitleEl.setAttribute('href', card.dataset.url);
                }
            }
            if (fanRatingEl) { fanRatingEl.textContent = card.dataset.rating || ''; }
            if (fanGenreEl) { fanGenreEl.textContent = card.dataset.genre || ''; }
            if (fanReviewsEl) { fanReviewsEl.textContent = card.dataset.reviews || '0'; }
        };

        var applyFanLayout = function () {
            var cfg = getResponsiveFanConfig();
            carousel.style.setProperty('--fan-card-w', cfg.cardW + 'px');

            cards.forEach(function (card, idx) {
                var d = getSignedOffset(idx, activeIndex);
                var absD = Math.abs(d);
                var sign = d < 0 ? -1 : (d > 0 ? 1 : 0);

                var x = 0;
                var y = -10;
                var rot = 0;
                var scale = 1;
                var z = 30;
                var bright = 1;
                var opacity = 1;
                var isHidden = false;

                if (absD === 0) {
                    x = 0;
                    y = -10;
                    rot = 0;
                    scale = 1;
                    z = 30;
                    bright = 1;
                    opacity = 1;
                } else if (absD === 1 && cfg.maxSide >= 1) {
                    x = sign * cfg.x1;
                    y = cfg.y1;
                    rot = sign * cfg.rot1;
                    scale = 0.86;
                    z = 20;
                    bright = 0.82;
                    opacity = 1;
                } else if (absD === 2 && cfg.maxSide >= 2) {
                    x = sign * cfg.x2;
                    y = cfg.y2;
                    rot = sign * cfg.rot2;
                    scale = 0.72;
                    z = 10;
                    bright = 0.62;
                    opacity = 0.96;
                } else {
                    x = sign * (cfg.x2 + 110);
                    y = cfg.y2 + 34;
                    rot = sign * (cfg.rot2 + 6);
                    scale = 0.56;
                    z = 1;
                    bright = 0.35;
                    opacity = 0;
                    isHidden = true;
                }

                card.style.setProperty('--fan-x', x + 'px');
                card.style.setProperty('--fan-y', y + 'px');
                card.style.setProperty('--fan-rot', rot + 'deg');
                card.style.setProperty('--fan-scale', String(scale));
                card.style.setProperty('--fan-z', String(z));
                card.style.setProperty('--fan-bright', String(bright));
                card.style.setProperty('--fan-opacity', String(opacity));

                card.classList.toggle('is-center', absD === 0);
                card.classList.toggle('is-hidden-slot', isHidden);
                card.setAttribute('aria-hidden', isHidden ? 'true' : 'false');
            });

            if (rangeBadge) {
                rangeBadge.textContent = '#' + (activeIndex + 1) + ' / ' + totalCards;
            }

            if (dotsContainer) {
                dotsContainer.querySelectorAll('.arc-dot-btn').forEach(function (dot, idx) {
                    dot.classList.toggle('is-active', idx === activeIndex);
                });
            }

            updateSpotlightMeta(cards[activeIndex]);
        };

        var goTo = function (targetIndex) {
            activeIndex = ((targetIndex % totalCards) + totalCards) % totalCards;
            applyFanLayout();
        };

        var setHoveredCard = function (card) {
            if (hoveredCard && hoveredCard !== card) {
                hoveredCard.classList.remove('is-hovered');
            }
            hoveredCard = card;
            if (card) {
                card.classList.add('is-hovered');
                updateSpotlightMeta(card);
            } else {
                updateSpotlightMeta(cards[activeIndex]);
            }
        };

        cards.forEach(function (card, idx) {
            var link = card.querySelector('.arc-poster-link');

            card.addEventListener('mouseenter', function () {
                if (!card.classList.contains('is-hidden-slot')) {
                    setHoveredCard(card);
                }
            });
            card.addEventListener('mouseleave', function () {
                if (hoveredCard === card) {
                    setHoveredCard(null);
                }
            });

            // Clicking a side poster rotates it smoothly to the center spotlight; clicking the center poster opens its detail page.
            if (link) {
                link.addEventListener('click', function (event) {
                    if (idx !== activeIndex) {
                        event.preventDefault();
                        goTo(idx);
                    }
                });
            }
        });

        carousel.addEventListener('mouseleave', function () {
            setHoveredCard(null);
        });

        prevButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                goTo(activeIndex - 1);
            });
        });
        nextButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                goTo(activeIndex + 1);
            });
        });

        viewport.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                goTo(activeIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                goTo(activeIndex + 1);
            }
        });

        // Touch swipe support
        viewport.addEventListener('touchstart', function (event) {
            if (!event.touches || event.touches.length !== 1) { return; }
            touchStartX = event.touches[0].clientX;
            touchStartY = event.touches[0].clientY;
        }, { passive: true });

        viewport.addEventListener('touchend', function (event) {
            if (touchStartX === null || !event.changedTouches || !event.changedTouches.length) { return; }
            var dx = event.changedTouches[0].clientX - touchStartX;
            var dy = event.changedTouches[0].clientY - touchStartY;
            touchStartX = null;
            touchStartY = null;
            if (Math.abs(dx) > 36 && Math.abs(dx) > Math.abs(dy)) {
                goTo(activeIndex + (dx < 0 ? 1 : -1));
            }
        }, { passive: true });

        var resizeRaf = null;
        window.addEventListener('resize', function () {
            if (resizeRaf) { window.cancelAnimationFrame(resizeRaf); }
            resizeRaf = window.requestAnimationFrame(function () {
                applyFanLayout();
            });
        });

        buildDots();
        applyFanLayout();
    });

    // Star rating input (movie detail / review form)
    var starInputs = document.querySelectorAll('.star-rating-input');
    starInputs.forEach(function (container) {
        var buttons = container.querySelectorAll('.star-btn');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var value = parseInt(btn.getAttribute('data-value'), 10);
                buttons.forEach(function (b) {
                    var v = parseInt(b.getAttribute('data-value'), 10);
                    if (v <= value) {
                        b.classList.add('selected');
                        b.setAttribute('aria-checked', 'true');
                    } else {
                        b.classList.remove('selected');
                        b.setAttribute('aria-checked', 'false');
                    }
                });
                container.dataset.value = value;
                container.dataset.rating = value;
            });
        });
        // initialize from data attributes if present
        var initial = container.dataset.value || container.dataset.rating;
        if (initial) {
            var v = parseInt(initial, 10);
            var btns = container.querySelectorAll('.star-btn');
            btns.forEach(function (b) {
                if (parseInt(b.getAttribute('data-value'), 10) <= v) {
                    b.classList.add('selected');
                    b.setAttribute('aria-checked', 'true');
                }
            });
        }
    });

    // Review form: push selected star rating into the hidden field on submit
    var reviewForm = document.getElementById('reviewForm');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function () {
            var container = reviewForm.querySelector('.star-rating-input');
            var hidden = reviewForm.querySelector('input[name="reviewRating"]');
            var value = 0;
            if (container) {
                value = parseInt(container.dataset.value || container.dataset.rating || '0', 10) || 0;
            }
            if (hidden) { hidden.value = value; }
        });
    }

    // Review sort: navigate to the detail page with the selected sort order
    var reviewSort = document.getElementById('reviewSort');
    if (reviewSort) {
        reviewSort.addEventListener('change', function () {
            var gameId = this.getAttribute('data-game-id');
            if (!gameId) { return; }
            var url = 'index.php?action=detail&id=' + encodeURIComponent(gameId) + '&sort=' + encodeURIComponent(this.value);
            window.location.href = url;
        });
    }

    // Review read more / like / spoiler reveal toggles
    document.querySelectorAll('.review-card').forEach(function (card) {
        var revealBtn = card.querySelector('[data-reveal-spoiler]');
        if (revealBtn) {
            revealBtn.addEventListener('click', function () {
                var wrap = card.querySelector('.review-content-wrap');
                if (wrap) { wrap.classList.remove('is-spoiler-blurred'); }
                revealBtn.remove();
            });
        }
        var toggle = card.querySelector('.review-toggle');
        if (toggle) {
            toggle.addEventListener('click', function () {
                var full = card.querySelector('.review-content-full');
                var shortEl = card.querySelector('.review-content-short');
                var expanded = card.classList.toggle('expanded');
                if (full) { full.style.display = expanded ? 'block' : 'none'; }
                if (shortEl) { shortEl.style.display = expanded ? 'none' : 'block'; }
                toggle.textContent = expanded ? 'Read Less' : 'Read More';
            });
        }
        var like = card.querySelector('[data-review-like]');
        if (like) {
            like.addEventListener('click', function () {
                var liked = like.classList.toggle('is-liked');
                like.setAttribute('aria-pressed', liked ? 'true' : 'false');
                like.textContent = liked ? '♥ Liked' : '♡ Like';
            });
        }
        var likeForm = card.querySelector('.review-like-form');
        if (likeForm) {
            likeForm.addEventListener('submit', function (event) {
                event.preventDefault();
                var btn = likeForm.querySelector('.review-like-persistent');
                if (btn && btn.disabled) { return; }
                if (btn) { btn.disabled = true; }
                fetch(likeForm.getAttribute('action') || 'index.php?action=toggleReviewLike', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new FormData(likeForm),
                    credentials: 'same-origin'
                })
                .then(function (res) { return res.json().catch(function () { return null; }); })
                .then(function (data) {
                    if (!data) {
                        likeForm.submit();
                        return;
                    }
                    if (!data.ok && data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }
                    if (data.ok && btn) {
                        var isLiked = !!data.liked;
                        var count = typeof data.likes === 'number' ? data.likes : 0;
                        btn.classList.toggle('is-liked', isLiked);
                        btn.innerHTML = '<i class="' + (isLiked ? 'fas' : 'far') + ' fa-heart"></i> ' + (isLiked ? 'Liked' : 'Like') + ' (' + count + ')';
                    }
                })
                .catch(function () {
                    likeForm.submit();
                })
                .finally(function () {
                    if (btn) { btn.disabled = false; }
                });
            });
        }
    });

    // Detail pages initially show three audience reviews; reveal the remaining
    // three records from the current six-review page only when requested.
    var showMoreReviews = document.querySelector('[data-review-show-more]');
    var reviewsExpandKey = null;
    if (showMoreReviews) {
        var detailParams = window.URLSearchParams ? new URLSearchParams(window.location.search) : null;
        var detailId = detailParams ? (detailParams.get('id') || '0') : '0';
        var detailPage = detailParams ? (detailParams.get('reviewPage') || '1') : '1';
        reviewsExpandKey = 'mr_reviews_expanded_' + detailId + '_' + detailPage;

        var setReviewsExpanded = function (expanded) {
            var section = showMoreReviews.closest('.reviews-section') || document;
            var extraCards = section.querySelectorAll('.reviews-list .review-card:nth-child(n+4)');
            extraCards.forEach(function (card) {
                card.classList.toggle('is-revealed', expanded);
            });
            showMoreReviews.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            showMoreReviews.textContent = expanded ? 'Show less reviews' : 'Show more reviews';
            try {
                if (expanded) {
                    sessionStorage.setItem(reviewsExpandKey, '1');
                } else {
                    sessionStorage.removeItem(reviewsExpandKey);
                }
            } catch (e) {}
        };

        var savedExpanded = false;
        try { savedExpanded = sessionStorage.getItem(reviewsExpandKey) === '1'; } catch (e) {}
        setReviewsExpanded(savedExpanded);

        showMoreReviews.addEventListener('click', function () {
            var isExpanded = showMoreReviews.getAttribute('aria-expanded') === 'true';
            setReviewsExpanded(!isExpanded);
        });
    }

    // Deep-link directly to a specific review (#review-ID or ?reviewId=ID) from Activity History
    var targetReviewId = null;
    var hashMatch = window.location.hash.match(/^#review-(\d+)$/);
    if (hashMatch) {
        targetReviewId = hashMatch[1];
    } else if (window.URLSearchParams) {
        var urlParams = new URLSearchParams(window.location.search);
        var qReviewId = urlParams.get('reviewId');
        if (qReviewId && /^\d+$/.test(qReviewId)) {
            targetReviewId = qReviewId;
        }
    }
    if (targetReviewId) {
        var targetReviewCard = document.getElementById('review-' + targetReviewId)
            || document.querySelector('.reviews-list .review-card[data-review-id="' + targetReviewId + '"]');
        if (targetReviewCard) {
            var reviewsSection = targetReviewCard.closest('.reviews-section');
            (reviewsSection || document).querySelectorAll('.reviews-list .review-card:nth-child(n+4)').forEach(function (card) {
                card.classList.add('is-revealed');
            });
            if (showMoreReviews) {
                showMoreReviews.setAttribute('aria-expanded', 'true');
                showMoreReviews.textContent = 'Show less reviews';
            }
            targetReviewCard.classList.remove('is-filter-hidden');
            targetReviewCard.classList.add('is-revealed', 'is-target-highlight');
            window.requestAnimationFrame(function () {
                setTimeout(function () {
                    targetReviewCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 80);
            });
        }
    }

    // Interactive rating breakdown filter on Movie Detail page
    var ratingFilterButtons = document.querySelectorAll('[data-rating-filter]');
    if (ratingFilterButtons.length) {
        var filterBar = document.getElementById('ratingFilterBar');
        var filterText = document.getElementById('ratingFilterText');
        var filterEmpty = document.getElementById('ratingFilterEmpty');
        var clearBtn = document.querySelector('[data-rating-clear]');
        var reviewCards = document.querySelectorAll('.reviews-list .review-card');
        var activeRatingFilter = null;

        var applyRatingFilter = function (stars) {
            if (activeRatingFilter === stars) { stars = null; }
            activeRatingFilter = stars;

            ratingFilterButtons.forEach(function (btn) {
                var isSelected = stars !== null && parseInt(btn.getAttribute('data-rating-filter'), 10) === stars;
                btn.classList.toggle('is-active', isSelected);
                btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });

            var visibleCount = 0;
            reviewCards.forEach(function (card) {
                card.classList.remove('is-filter-match', 'is-filter-hidden');
                if (stars === null) { return; }
                var cardRating = parseInt(card.getAttribute('data-rating'), 10) || 0;
                if (cardRating === stars) {
                    card.classList.add('is-filter-match');
                    visibleCount++;
                } else {
                    card.classList.add('is-filter-hidden');
                }
            });

            if (filterBar && filterText) {
                if (stars === null) {
                    filterBar.hidden = true;
                } else {
                    filterBar.hidden = false;
                    filterText.textContent = stars + ' star' + (stars === 1 ? '' : 's') + ' (' + visibleCount + ')';
                }
            }
            if (filterEmpty) {
                filterEmpty.hidden = (stars === null || visibleCount > 0);
            }
            if (showMoreReviews) {
                showMoreReviews.style.display = (stars === null) ? '' : 'none';
            }
        };

        ratingFilterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var stars = parseInt(btn.getAttribute('data-rating-filter'), 10);
                applyRatingFilter(stars);
            });
        });
        if (clearBtn) {
            clearBtn.addEventListener('click', function () { applyRatingFilter(null); });
        }
    }

    // Account dashboard panels stay on the same page for a smooth profile flow.
    var profileTabs = document.querySelector('[data-profile-tabs]');
    if (profileTabs) {
        var activateProfileTab = function (name) {
            profileTabs.querySelectorAll('[data-tab]').forEach(function (tab) { tab.classList.toggle('active', tab.dataset.tab === name); });
            document.querySelectorAll('[data-panel]').forEach(function (panel) { panel.classList.toggle('active', panel.dataset.panel === name); });
        };
        profileTabs.querySelectorAll('[data-tab]').forEach(function (tab) { tab.addEventListener('click', function () { activateProfileTab(tab.dataset.tab); }); });
        document.querySelectorAll('[data-open-tab]').forEach(function (button) { button.addEventListener('click', function () { activateProfileTab(button.dataset.openTab); }); });
    }
    var profileForm = document.querySelector('[data-profile-form]');
    var profileEdit = document.querySelector('[data-profile-edit]');
    if (profileForm && profileEdit) {
        profileForm.hidden = true;
        profileEdit.setAttribute('aria-expanded', 'false');
        profileEdit.addEventListener('click', function () {
            var willOpen = profileForm.hidden;
            profileForm.hidden = !willOpen;
            profileEdit.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            if (willOpen) {
                profileForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                var bioField = profileForm.querySelector('textarea[name="biography"]');
                if (bioField) {
                    bioField.focus({ preventScroll: true });
                }
            }
        });
        var profileCancel = profileForm.querySelector('[data-profile-cancel]');
        if (profileCancel) {
            profileCancel.addEventListener('click', function () {
                profileForm.hidden = true;
                profileEdit.setAttribute('aria-expanded', 'false');
            });
        }
    }

    // Quick actions on movie detail (add to list / favorites)
    document.querySelectorAll('[data-action]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var action = btn.getAttribute('data-action');
            if (action === 'fav') {
                var isFav = btn.classList.toggle('fav-active');
                btn.textContent = isFav ? '♥ Favorited' : '♥ Add to Favorites';
            } else if (action === 'list') {
                var isListed = btn.classList.toggle('list-added');
                btn.textContent = isListed ? '✓ In Your List' : '+ Add to List';
            }
        });
    });

    // Home hero multi-movie trailer switcher with segmented progress bar
    var heroSection = document.getElementById('homeVideoHero');
    if (heroSection && heroSection.dataset.heroSlides) {
        var heroSlides = [];
        try {
            heroSlides = JSON.parse(heroSection.dataset.heroSlides);
        } catch (err) {
            heroSlides = [];
        }
        if (heroSlides.length > 1) {
            var heroFrame = document.getElementById('homeHeroYoutubeFrame');
            var heroContent = document.getElementById('homeHeroContent');
            var heroKicker = document.getElementById('homeHeroKicker');
            var heroTitleEl = document.getElementById('featuredMovieTitle');
            var heroRatingEl = document.getElementById('homeHeroRatingValue');
            var heroYearEl = document.getElementById('homeHeroYearValue');
            var heroGenresEl = document.getElementById('homeHeroGenresValue');
            var heroDescEl = document.getElementById('homeHeroDescription');
            var heroActionEl = document.getElementById('homeHeroAction');
            var heroCounterEl = document.getElementById('homeHeroCounter');
            var heroActiveNameEl = document.getElementById('homeHeroActiveName');
            var segButtons = heroSection.querySelectorAll('[data-hero-seg]');
            var prevBtn = heroSection.querySelector('[data-hero-prev]');
            var nextBtn = heroSection.querySelector('[data-hero-next]');

            var SLIDE_DURATION = 9000;
            var activeIdx = 0;
            var elapsedMs = 0;
            var lastTick = performance.now();
            var switchTimer = null;
            var speedRetries = [];

            var clearSpeedRetries = function () {
                while (speedRetries.length) {
                    clearTimeout(speedRetries.pop());
                }
            };

            var applyVideoSpeed = function (speed) {
                clearSpeedRetries();
                var targetSpeed = (typeof speed === 'number' && speed > 0) ? speed : 1;
                var sendSpeed = function () {
                    if (heroFrame && heroFrame.contentWindow) {
                        try {
                            heroFrame.contentWindow.postMessage(JSON.stringify({
                                event: 'command',
                                func: 'setPlaybackRate',
                                args: [targetSpeed]
                            }), '*');
                        } catch (err) {
                            // cross-origin safeguard
                        }
                    }
                };
                sendSpeed();
                [150, 400, 800, 1500, 2500].forEach(function (delay) {
                    speedRetries.push(setTimeout(sendSpeed, delay));
                });
            };

            window.addEventListener('message', function (event) {
                if (!event || !event.data || typeof event.data !== 'string') { return; }
                try {
                    var data = JSON.parse(event.data);
                    if (data && (data.event === 'onReady' || (data.info && typeof data.info.playerState !== 'undefined'))) {
                        var cur = heroSlides[activeIdx];
                        var spd = (cur && cur.speed) ? cur.speed : 1;
                        if (heroFrame && heroFrame.contentWindow) {
                            heroFrame.contentWindow.postMessage(JSON.stringify({
                                event: 'command',
                                func: 'setPlaybackRate',
                                args: [spd]
                            }), '*');
                        }
                    }
                } catch (e) {}
            });

            var buildYoutubeEmbedUrl = function (trailerId, startTime) {
                var startParam = (startTime && parseInt(startTime, 10) > 0) ? ('&start=' + parseInt(startTime, 10)) : '';
                return 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(trailerId)
                    + '?autoplay=1&mute=1&loop=1&playlist=' + encodeURIComponent(trailerId)
                    + '&controls=0&playsinline=1&rel=0&showinfo=0&iv_load_policy=3&modestbranding=1&disablekb=1&enablejsapi=1'
                    + startParam;
            };

            var renderHeroProgress = function (ratio) {
                segButtons.forEach(function (btn, idx) {
                    var fill = btn.querySelector('.home-hero-progress-fill');
                    var isActive = (idx === activeIdx);
                    var isDone = (idx < activeIdx);
                    btn.classList.toggle('is-active', isActive);
                    btn.classList.toggle('is-done', isDone);
                    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    if (fill) {
                        fill.style.transform = 'scaleX(' + (isActive ? ratio : (isDone ? 1 : 0)) + ')';
                    }
                });
            };

            var showHeroSlide = function (nextIndex) {
                activeIdx = (nextIndex + heroSlides.length) % heroSlides.length;
                elapsedMs = 0;
                lastTick = performance.now();
                var slide = heroSlides[activeIdx];

                heroSection.style.setProperty('--home-hero-poster', "url('" + slide.poster.replace(/'/g, "\\'") + "')");
                heroSection.classList.toggle('has-video', Boolean(slide.trailerId));

                if (heroFrame) {
                    if (slide.trailerId) {
                        heroFrame.hidden = false;
                        heroFrame.src = buildYoutubeEmbedUrl(slide.trailerId, slide.start);
                        heroFrame.onload = function () {
                            applyVideoSpeed(slide.speed || 1);
                        };
                    } else {
                        heroFrame.hidden = true;
                        heroFrame.src = 'about:blank';
                    }
                }
                applyVideoSpeed(slide.speed || 1);

                if (heroCounterEl) {
                    var idxStr = String(activeIdx + 1).padStart(2, '0');
                    var totalStr = String(heroSlides.length).padStart(2, '0');
                    heroCounterEl.textContent = idxStr + ' / ' + totalStr;
                }
                if (heroActiveNameEl) {
                    heroActiveNameEl.textContent = slide.title;
                }

                if (heroContent) {
                    heroContent.classList.add('is-switching');
                    if (switchTimer) { clearTimeout(switchTimer); }
                    switchTimer = setTimeout(function () {
                        if (heroKicker) { heroKicker.textContent = slide.kicker || 'Featured Movie'; }
                        if (heroTitleEl) { heroTitleEl.textContent = slide.title; }
                        if (heroRatingEl) { heroRatingEl.textContent = slide.rating; }
                        if (heroYearEl) {
                            heroYearEl.textContent = slide.year || '';
                            heroYearEl.hidden = !slide.year;
                        }
                        if (heroGenresEl) { heroGenresEl.textContent = slide.genres; }
                        if (heroDescEl) { heroDescEl.textContent = slide.description; }
                        if (heroActionEl) { heroActionEl.setAttribute('href', slide.detailUrl); }
                        heroContent.classList.remove('is-switching');
                    }, 140);
                }

                renderHeroProgress(0);
            };

            segButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var idx = parseInt(btn.dataset.heroSeg || '0', 10);
                    if (!isNaN(idx)) { showHeroSlide(idx); }
                });
            });
            if (prevBtn) {
                prevBtn.addEventListener('click', function () { showHeroSlide(activeIdx - 1); });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', function () { showHeroSlide(activeIdx + 1); });
            }

            var stepHeroProgress = function (now) {
                var delta = now - lastTick;
                lastTick = now;
                if (!document.hidden) {
                    elapsedMs += Math.min(delta, 100);
                    var ratio = Math.min(1, elapsedMs / SLIDE_DURATION);
                    renderHeroProgress(ratio);
                    if (elapsedMs >= SLIDE_DURATION) {
                        showHeroSlide(activeIdx + 1);
                    }
                }
                window.requestAnimationFrame(stepHeroProgress);
            };
            if (heroFrame) {
                heroFrame.addEventListener('load', function () {
                    applyVideoSpeed(heroSlides[activeIdx] ? (heroSlides[activeIdx].speed || 1) : 1);
                });
            }
            renderHeroProgress(0);
            applyVideoSpeed(heroSlides[0] ? (heroSlides[0].speed || 1) : 1);
            window.requestAnimationFrame(stepHeroProgress);
        }
    }

    // Cookie Consent Banner & Preferences Modal
    var cookieBanner = document.getElementById('cookieBanner');
    var cookieModal = document.getElementById('cookieModal');
    var openCookieBtn = document.getElementById('openCookieSettingsBtn');
    var prefToggle = document.getElementById('cookiePrefToggle');
    var analyticsToggle = document.getElementById('cookieAnalyticsToggle');

    if (cookieBanner && cookieModal) {
        var openCookieModal = function () {
            cookieModal.hidden = false;
            document.body.classList.add('cookie-modal-open');
        };
        var closeCookieModal = function () {
            cookieModal.hidden = true;
            document.body.classList.remove('cookie-modal-open');
        };
        var saveCookieChoice = function (preferences, analytics) {
            if (prefToggle) { prefToggle.checked = !!preferences; }
            if (analyticsToggle) { analyticsToggle.checked = !!analytics; }
            cookieBanner.hidden = true;
            cookieBanner.setAttribute('data-cookie-has-consent', '1');
            cookieBanner.setAttribute('data-cookie-pref', preferences ? '1' : '0');
            cookieBanner.setAttribute('data-cookie-analytics', analytics ? '1' : '0');
            closeCookieModal();

            fetch('index.php?action=saveCookieConsent', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    preferences: !!preferences,
                    analytics: !!analytics
                }),
                credentials: 'same-origin'
            }).catch(function () {
                // Fallback client cookie if network call fails
                document.cookie = 'mr_cookie_consent=' + encodeURIComponent(JSON.stringify({
                    essential: true,
                    preferences: !!preferences,
                    analytics: !!analytics,
                    version: '1.0'
                })) + '; path=/; max-age=15552000; SameSite=Lax';
            });
        };

        var acceptBtn = document.getElementById('cookieAcceptBtn');
        var rejectBtn = document.getElementById('cookieRejectBtn');
        var customizeBtn = document.getElementById('cookieCustomizeBtn');
        var modalCloseBtn = document.getElementById('cookieModalClose');
        var modalAcceptBtn = document.getElementById('cookieModalAcceptBtn');
        var modalRejectBtn = document.getElementById('cookieModalRejectBtn');
        var modalSaveBtn = document.getElementById('cookieModalSaveBtn');

        if (acceptBtn) { acceptBtn.addEventListener('click', function () { saveCookieChoice(true, true); }); }
        if (rejectBtn) { rejectBtn.addEventListener('click', function () { saveCookieChoice(false, false); }); }
        if (customizeBtn) { customizeBtn.addEventListener('click', openCookieModal); }
        if (openCookieBtn) { openCookieBtn.addEventListener('click', openCookieModal); }
        if (modalCloseBtn) { modalCloseBtn.addEventListener('click', closeCookieModal); }
        if (modalAcceptBtn) { modalAcceptBtn.addEventListener('click', function () { saveCookieChoice(true, true); }); }
        if (modalRejectBtn) { modalRejectBtn.addEventListener('click', function () { saveCookieChoice(false, false); }); }
        if (modalSaveBtn) {
            modalSaveBtn.addEventListener('click', function () {
                saveCookieChoice(prefToggle ? prefToggle.checked : false, analyticsToggle ? analyticsToggle.checked : false);
            });
        }
        cookieModal.addEventListener('click', function (event) {
            if (event.target === cookieModal) { closeCookieModal(); }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !cookieModal.hidden) { closeCookieModal(); }
        });
    }

    // Footer year
    var yearEl = document.getElementById('footerYear');
    if (yearEl) { yearEl.textContent = new Date().getFullYear(); }
});

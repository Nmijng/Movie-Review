(function () {
    'use strict';

    function showDemoToast(message) {
        var existing = document.getElementById('mrStaticToast');
        if (existing) existing.remove();
        var toast = document.createElement('div');
        toast.id = 'mrStaticToast';
        toast.textContent = message;
        toast.style.cssText = [
            'position:fixed',
            'bottom:24px',
            'right:24px',
            'z-index:99999',
            'background:#111827',
            'color:#f9fafb',
            'border:1px solid rgba(255,255,255,0.16)',
            'border-left:4px solid #e11d48',
            'padding:12px 18px',
            'border-radius:10px',
            'font-size:14px',
            'box-shadow:0 12px 30px rgba(0,0,0,0.4)',
            'max-width:360px',
            'line-height:1.4'
        ].join(';');
        document.body.appendChild(toast);
        setTimeout(function () {
            if (toast.parentNode) toast.remove();
        }, 4000);
    }

    var sessionKey = 'mr_static_demo_session';
    var accountsKey = 'mr_static_demo_accounts';
    var demoAccounts = [
        { username: 'admin', email: 'admin@moviereview.local', password: 'admin123', role: 'admin' },
        { username: 'player', email: 'player@moviereview.local', password: 'player123', role: 'member' }
    ];

    function readJson(key, fallback) {
        try {
            var value = localStorage.getItem(key);
            return value ? JSON.parse(value) : fallback;
        } catch (e) {
            return fallback;
        }
    }

    function writeJson(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (e) {
            return false;
        }
    }

    function getRegisteredAccounts() {
        var accounts = readJson(accountsKey, []);
        return Array.isArray(accounts) ? accounts : [];
    }

    function getDemoSession() {
        return readJson(sessionKey, null);
    }

    function setDemoSession(account) {
        return writeJson(sessionKey, {
            username: account.username,
            email: account.email,
            role: account.role || 'member'
        });
    }

    function clearDemoSession() {
        try {
            localStorage.removeItem(sessionKey);
        } catch (e) {}
    }

    function applyStaticSessionToHeader() {
        var session = getDemoSession();
        var navRight = document.querySelector('.nav-right');
        if (!navRight) return;

        if (session) {
            navRight.querySelectorAll('a[href="login.html"], a[href="register.html"]').forEach(function (link) {
                link.remove();
            });
            if (!navRight.querySelector('[data-static-session]')) {
                var welcome = document.createElement('a');
                welcome.href = 'index.html';
                welcome.className = 'btn btn-ghost btn-sm';
                welcome.setAttribute('data-static-session', 'true');
                welcome.textContent = session.username;

                var logout = document.createElement('button');
                logout.type = 'button';
                logout.className = 'btn btn-primary btn-sm';
                logout.setAttribute('data-static-session', 'true');
                logout.textContent = 'Logout';
                logout.addEventListener('click', function () {
                    clearDemoSession();
                    showDemoToast('Logged out.');
                    window.setTimeout(function () { window.location.href = 'index.html'; }, 250);
                });

                navRight.appendChild(welcome);
                navRight.appendChild(logout);
            }
        }
    }

    applyStaticSessionToHeader();

    // 1. Intercept header search forms -> movies.html?search=...
    document.querySelectorAll('form[action="index.html"], form[action="movies.html"]').forEach(function (form) {
        if (form.id === 'moviesFilterForm') return;
        form.addEventListener('submit', function (e) {
            var searchInput = form.querySelector('input[name="search"], input[name="q"]');
            if (searchInput) {
                e.preventDefault();
                var val = (searchInput.value || '').trim();
                window.location.href = 'movies.html' + (val ? '?search=' + encodeURIComponent(val) : '');
            }
        });
    });

    // 2. Client-side filtering & sorting on movies.html
    if (Array.isArray(window.MR_STATIC_MOVIES)) {
        var movieById = {};
        window.MR_STATIC_MOVIES.forEach(function (m) {
            movieById[String(m.id)] = m;
        });

        var filterForm = document.getElementById('moviesFilterForm');
        var cardsContainer = document.querySelector('.game-grid, .movie-grid, .movies-grid, .game-list');
        var cards = Array.prototype.slice.call(document.querySelectorAll('.game-card, .game-row'));
        if (cards.length > 0 && !cardsContainer) {
            cardsContainer = cards[0].parentElement;
        }

        function getCardId(el) {
            var link = el.querySelector('a[href*="movie-"]');
            if (!link) return null;
            var match = link.getAttribute('href').match(/movie-(\d+)\.html/);
            return match ? match[1] : null;
        }

        function applyMovieFilters() {
            var params = new URLSearchParams(window.location.search);
            var genre = (params.get('genre') || '').trim();
            var platform = (params.get('platform') || '').trim();
            var type = (params.get('type') || '').trim().toLowerCase();
            var year = (params.get('year') || '').trim();
            var search = (params.get('search') || '').trim().toLowerCase();
            var sort = (params.get('sort') || 'rating').trim();

            if (filterForm) {
                var gSel = filterForm.querySelector('select[name="genre"]');
                var pSel = filterForm.querySelector('select[name="platform"]');
                var tSel = filterForm.querySelector('select[name="type"]');
                var ySel = filterForm.querySelector('select[name="year"]');
                var sSel = filterForm.querySelector('select[name="sort"]');
                if (gSel) gSel.value = genre;
                if (pSel) pSel.value = platform;
                if (tSel) tSel.value = type;
                if (ySel) ySel.value = year;
                if (sSel) sSel.value = sort;
            }

            var heroAccent = document.querySelector('.genre-hero-accent');
            var heroMain = document.querySelector('.genre-hero-main');
            if (heroAccent && heroMain) {
                if (genre) {
                    heroAccent.textContent = genre;
                    heroMain.textContent = 'Movies';
                } else if (search) {
                    heroAccent.textContent = 'Search:';
                    heroMain.textContent = '"' + params.get('search') + '"';
                } else {
                    heroAccent.textContent = 'Explore';
                    heroMain.textContent = 'Movies';
                }
            }

            var visibleCards = [];
            cards.forEach(function (card) {
                var id = getCardId(card);
                var m = id ? movieById[id] : null;
                if (!m) {
                    card.style.display = '';
                    visibleCards.push({ el: card, m: null });
                    return;
                }

                var ok = true;
                if (genre) {
                    ok = m.genres.some(function (g) { return g.toLowerCase() === genre.toLowerCase(); });
                }
                if (ok && platform) {
                    ok = m.platforms.some(function (p) { return p.toLowerCase().indexOf(platform.toLowerCase()) !== -1; });
                }
                if (ok && type) {
                    ok = (m.media_type || 'movie').toLowerCase() === type;
                }
                if (ok && year) {
                    var y = parseInt((m.release_date || '').slice(0, 4), 10) || 0;
                    if (year === 'classics') ok = y > 0 && y <= 2024;
                    else ok = String(y) === year;
                }
                if (ok && search) {
                    ok = (m.title || '').toLowerCase().indexOf(search) !== -1 ||
                         (m.tagline || '').toLowerCase().indexOf(search) !== -1;
                }

                card.style.display = ok ? '' : 'none';
                if (ok) visibleCards.push({ el: card, m: m });
            });

            if (cardsContainer && visibleCards.length > 0) {
                visibleCards.sort(function (a, b) {
                    if (!a.m || !b.m) return 0;
                    if (sort === 'alpha') return a.m.title.localeCompare(b.m.title);
                    if (sort === 'mostReviewed') return b.m.review_count - a.m.review_count;
                    if (sort === 'recent') return (b.m.release_date || '').localeCompare(a.m.release_date || '');
                    return b.m.rating - a.m.rating;
                });
                visibleCards.forEach(function (item) {
                    cardsContainer.appendChild(item.el);
                });
            }

            var countStrong = document.querySelectorAll('.movies-results-count strong');
            if (countStrong.length >= 2) {
                countStrong[0].textContent = String(visibleCards.length);
                countStrong[1].textContent = String(cards.length);
            }
        }

        if (filterForm) {
            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var fd = new FormData(filterForm);
                var next = new URLSearchParams();
                ['genre', 'platform', 'type', 'year', 'sort', 'search'].forEach(function (k) {
                    var v = (fd.get(k) || '').toString().trim();
                    if (v) next.set(k, v);
                });
                var qs = next.toString();
                window.history.replaceState(null, '', 'movies.html' + (qs ? '?' + qs : ''));
                applyMovieFilters();
            });
        }

        applyMovieFilters();
    }

    // 3. Demo login and registration in static preview mode
    var loginForm = document.querySelector('form.auth-form[action="login.html"], form.auth-form[action="index.php?action=login"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var usernameInput = loginForm.querySelector('[name="username"]');
            var passwordInput = loginForm.querySelector('[name="password"]');
            var username = usernameInput ? usernameInput.value.trim() : '';
            var password = passwordInput ? passwordInput.value : '';
            var accounts = demoAccounts.concat(getRegisteredAccounts());
            var account = accounts.find(function (item) {
                return (item.username.toLowerCase() === username.toLowerCase() ||
                        item.email.toLowerCase() === username.toLowerCase()) &&
                        item.password === password;
            });

            if (!account) {
                showDemoToast('Invalid demo credentials. Try admin / admin123 or player / player123.');
                return;
            }

            if (!setDemoSession(account)) {
                showDemoToast('Login failed: browser storage is unavailable.');
                return;
            }
            showDemoToast('Welcome, ' + account.username + '!');
            window.setTimeout(function () { window.location.href = 'index.html'; }, 250);
        });
    }

    var registerForm = document.querySelector('form.auth-form[action="register.html"], form.auth-form[action="index.php?action=register"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var usernameInput = registerForm.querySelector('[name="username"]');
            var emailInput = registerForm.querySelector('[name="email"]');
            var passwordInput = registerForm.querySelector('[name="password"]');
            var username = usernameInput ? usernameInput.value.trim() : '';
            var email = emailInput ? emailInput.value.trim() : '';
            var password = passwordInput ? passwordInput.value : '';

            if (!/^[a-zA-Z0-9_]{3,}$/.test(username)) {
                showDemoToast('Username must contain at least 3 letters, numbers, or underscores.');
                return;
            }
            if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) {
                showDemoToast('Please enter a valid email address.');
                return;
            }
            if (password.length < 6) {
                showDemoToast('Password must be at least 6 characters.');
                return;
            }

            var accounts = demoAccounts.concat(getRegisteredAccounts());
            var duplicate = accounts.find(function (item) {
                return item.username.toLowerCase() === username.toLowerCase() ||
                       item.email.toLowerCase() === email.toLowerCase();
            });
            if (duplicate) {
                showDemoToast('That username or email is already in use.');
                return;
            }

            var registered = getRegisteredAccounts();
            var account = { username: username, email: email, password: password, role: 'member' };
            registered.push(account);
            if (!writeJson(accountsKey, registered) || !setDemoSession(account)) {
                showDemoToast('Registration failed: browser storage is unavailable.');
                return;
            }
            showDemoToast('Account created. Welcome, ' + username + '!');
            window.setTimeout(function () { window.location.href = 'index.html'; }, 250);
        });
    }

    // 4. Intercept other POST forms in static mode
    document.querySelectorAll('form[method="post"], form[method="POST"]').forEach(function (form) {
        if (form.classList.contains('auth-form')) return;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            showDemoToast('Static Preview Mode (GitHub Pages): Interactive database actions require a PHP + MySQL server.');
        });
    });

    // 4. Intercept cookie consent fetch if any
    var origFetch = window.fetch;
    if (typeof origFetch === 'function') {
        window.fetch = function (input, init) {
            var url = typeof input === 'string' ? input : (input && input.url ? input.url : '');
            if (url.indexOf('index.php') !== -1) {
                return Promise.resolve(new Response(JSON.stringify({ ok: true, staticPreview: true }), {
                    status: 200,
                    headers: { 'Content-Type': 'application/json' }
                }));
            }
            return origFetch.apply(this, arguments);
        };
    }
})();

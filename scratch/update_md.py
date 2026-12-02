md_path = r"D:\.ai-workspace\comp1841\report\COMP1841_Coursework_Report.md"

enriched_md = """# MovieReview: Relational PHP/MySQL CRUD & Community Review Platform
**Module:** COMP1841 — Web Programming 1 (2026/27 Term 1)  
**Module Leader:** Matt Prichard  
**Student Name:** *[Insert Full Name Here]*  
**Student ID:** *[Insert Student ID Here]*  
**Hosting Environment:** Localhost (XAMPP — Apache, PHP 8.2, MariaDB/MySQL InnoDB)  
**Database Name:** `movie_reviews_db` (Strict 3NF — 14 Tables, 16 Foreign Keys)

**Test Credentials:**
- **Admin:** `admin` / `admin123` (Full CRUD, moderation queue, contact inbox, SMTP configuration)
- **Member:** `player` / `player123` (Reviewing, comments, profile, ratings, notifications)

---

## 1. Introduction, Theme Rationale & Feature Matrix
In accordance with the Greenwich IT Solutions coursework brief, the lab-built PHP/MySQL Jokes CRUD foundation was re-contextualised into **MovieReview**, a data-driven film and television review platform. The "Book/film/game reviews" theme was selected because cinema catalogues naturally require rich relational modelling—including many-to-many genre classification, user-authored star ratings, community discussions, and poster media management—making it an ideal vehicle for demonstrating strict Third Normal Form (3NF) database design and PHP Data Objects (PDO) prepared statements (PHP Group, 2024).

Rather than replacing the taught controller/template architecture, the application extends the lab codebase using a central front controller (`index.php`), modular controllers (`MovieController`, `GameController`, `AuthController`, `CookieController`), dedicated service classes (`ModerationService`, `MailService`), and reusable PHP templates.

### 1.1 Architectural Feature Inventory Matrix
| Architectural Domain | Standard Lab / Core Requirement | Advanced Enterprise Extension Implemented |
|:---|:---|:---|
| **Database & Schema** | Basic 1:N jokes/categories schema | Strict **Third Normal Form (3NF)** with 14 InnoDB tables, 16 foreign keys, composite primary keys, cascade rules, and junction tables. |
| **Content Moderation** | None (direct DB insert) | **3-Tier Hybrid Moderation Pipeline:** Stage 1 fast regex/spam filter (<0.001s), Stage 2A Gemini AI toxicity scoring (0.0–1.0), Stage 2B offline NLP heuristics fallback. Triage into Approved, Pending, Rejected. |
| **Community & Reviews** | Plain text comments | 1–5 star rating widget, spoiler warning blur filter (`is-spoiler-blurred`) with reveal toggle, client-side star histogram filter, non-refreshing AJAX review likes, deep-linking with pulse highlight ring, and threaded review comments. |
| **Discovery & Visual Media** | Basic list view | Interactive **3D Fanned Arc Carousel** (Netflix/Apple TV style) with trigonometric rotation, auto-advancing 9s Hero video slider with segmented progress bars and YouTube API speed control, searchable Actors directory with monogram fallback. |
| **Communication & Email** | Static contact page | Zero-dependency **Native Socket Gmail SMTP Client** (STARTTLS 587 / SSL 465), real-time admin email forwarding, two-way admin reply dispatch, and user notification bell drawer with AJAX mark-read. |
| **Privacy & GDPR Compliance**| None | Full **GDPR / UK PECR Cookie Compliance:** First-visit banner, granular preferences modal, protocol-level cache purging (`Max-Age=0`), and database audit trail with SHA-256 IP anonymization. |
| **Security Architecture** | Plain/md5 passwords | **Bcrypt password hashing** (`PASSWORD_BCRYPT`), dual-credential identifier (username or email), cryptographic CSRF tokens (`hash_equals`), strict PDO prepared statements, and XSS sanitisation. |

---

## 2. System Design Diagrams (Placeholders)
- **[PLACEHOLDER 2.1 — ERD]:** Insert Lucidchart Crow's Foot ERD (14 tables, 16 foreign keys, strict 3NF). Guide: `part2/erd/lucidchart_erd_guide.txt`.
- **[PLACEHOLDER 2.2 — Navigation Diagram]:** Insert Navigation Structure Diagram. Reference: `part2/navigation/navigation_specification.md`.
- **[PLACEHOLDER 2.3 — Wireframes]:** Insert Desktop & Mobile Wireframes. Reference: `part2/wireframes/`.

---

## 3. Annotated System Walkthrough
All **37 numbered annotated screenshots** are stored in `D:\.ai-workspace\comp1841\report\screenshots\`:

### 3.1 Cookie Consent & Privacy Architecture
- `01_cookie_banner.png`: First-visit banner (Accept All, Reject Non-Essential, Customize).
- `02_cookie_preferences_modal.png`: Granular modal with Necessary, Preferences, Analytics toggles.
- *Technical Mechanics:* Protocol-level purging (`Max-Age=0` and `time() - 3600`) upon rejection. Audit table `cookie_consents` logs visitor token, category flags, and one-way SHA-256 hashed IP address without storing raw PII. Persistent "Cookie Settings" in footer.

### 3.2 Home Page Showcase & Hero Slider
- `03_home.png`, `04_genres_dropdown.png`, `30_home_spotlight_trailer.png`.
- *Technical Mechanics:* 8-movie cycle auto-advancing on 9s timer. Segmented pill progress bar animating live CSS `scaleX(ratio)` via `performance.now()`. Circular `(←)` `(→)` navigation buttons adjoining *Top Rated Movies >*. Video embedded via `youtube-nocookie.com` with start offset and cross-window `setPlaybackRate` speed adjustment via `postMessage`.

### 3.3 Movie Catalogue, Filtering & Search
- `05_catalogue_list.png`, `06_catalogue_filtered_grid.png`, `07_catalogue_search.png`.
- *Technical Mechanics:* HTML5 `<datalist id="movieSuggestions">` with 30+ canonical film autocomplete titles. Instant filter auto-submission on dropdown change. Frosted glass header blur when scrolling past 12px. Dual Grid vs List toggle with cookie persistence (`mr_pref_view`). Pagination preserving query parameters via `http_build_query()`.

### 3.4 Movie Detail, Cast, Reviews & Interactions
- `08_movie_detail_top.png`, `09_movie_detail_cast_reviews.png`, `33_detail_rating_filter_and_interactions.png`.
- *Technical Mechanics:* Spoiler warning blur filter (`is-spoiler-blurred`) with reveal toggle. 5-bar star rating histogram with one-click client-side filtering and reset button. Progressive review reveal ("Show more reviews") with `sessionStorage` state persistence. Non-refreshing AJAX review likes via JSON endpoint. Deep-linking (`#review-ID` / `?reviewId=ID`) with smooth scrolling and golden pulse highlight ring. Own-review preview for authors awaiting moderation.

### 3.5 Authentication, Review Validation, Moderation & Member Account
- `10_register.png`, `11_login.png`, `12_review_form.png`, `13_review_validation_error.png`, `32_ai_moderation_auto_reject.png`, `14_member_account.png`, `34_account_edit_profile_genres.png`, `35_account_my_requests_tab.png`.
- *Technical Mechanics:* Bcrypt hashing, dual identifier login (username or email). Multi-tier moderation screening on submit. Profile biography (500 chars limit) & multi-select favorite genres. 9-tab dashboard (Overview, My Reviews, Liked, Watchlist, Favorites, Comments, Ratings, Requests, Activity) with verified member badge. Real-time header notification bell with unread badge and AJAX mark-all-read endpoint (`action=markNotificationsRead`).

### 3.6 Contact Us & Gmail SMTP Delivery
- `15_contact_form_filled.png`, `16_contact_submitted.png`.
- *Technical Mechanics:* Pure-PHP socket SMTP client (`MailService.php`) supporting STARTTLS (587) / SSL (465) with Gmail App Password authentication. Real-time forwarding of visitor inquiries to admin inbox.

### 3.7 Administrator CRUD Workflow
- `17_admin_manage_movies.png`, `18_admin_add_movie_form.png`, `19_admin_movie_created.png`, `20_admin_edit_movie_form.png`, `21_admin_movie_edited_and_delete_button.png`, `22_admin_movie_deleted.png`.
- *Technical Mechanics:* Multi-genre M:N bridge mapping (`movie_genres`). Secure file upload with extension whitelist, `uniqid('movie_')` naming, and `uploads/` isolation. Pre-filled edit form preserving assets. CSRF token defense (`hash_equals()`) with filesystem cleanup on deletion.

### 3.8 Admin Moderation Desk, Contact Inbox & SMTP Drawer
- `23_admin_review_moderation.png`, `36_admin_comment_moderation.png`, `24_admin_contact_inbox.png`, `37_admin_contact_inline_reply.png`, `25_admin_gmail_smtp_drawer.png`.
- *Technical Mechanics:* 
  - **The Content Moderation Engine:** Stage 1 fast regex/spam filter (<0.001s), Stage 2A Gemini AI toxicity scoring (0.0–1.0), Stage 2B offline NLP heuristics fallback. Triage: Approved (<0.35), Pending (0.35–0.69), Rejected (>=0.70). Transparent algorithmic justification displayed to administrators.
  - **Comment Moderation:** Queue for pending discussion comments.
  - **Two-Way Contact Replies:** Admin reply dispatch sending real email via SMTP and syncing member notification bell.
  - **SMTP Settings Drawer:** In-dashboard credential management and "Send Test Email" diagnostic trigger.

### 3.9 Discover Hub, Actors Directory & Responsive Design
- `26_discover.png`, `27_actors_directory.png`, `31_actor_profile_filmography.png`, `28_mobile_home.png`, `29_mobile_catalogue.png`.
- *Technical Mechanics:* 3D Top 10 Fanned Arc Carousel with trigonometric rotation calculations (`x, y, rot, z, bright, opacity`), live metadata updates, touch swipe gestures, and keyboard arrow navigation. Searchable actor directory with monogram SVG fallback. Actor filmography profiles. 390px mobile viewport optimization.

---

## 4. Structured Testing Schedule & Defect Log
20 comprehensive test cases (TC01–TC20):
- **TC01–TC07:** CRUD Catalog Operations, multi-genre selection, file upload security, pre-filled edit, CSRF token validation, and cascade deletion.
- **TC08–TC11:** Authentication, Bcrypt password hashing, session regeneration, RBAC route protection, and member account management.
- **TC12–TC15:** Inbound contact form, zero-dependency SMTP email dispatch, two-way admin replies, and automated content moderation auto-rejection.
- **TC16–TC20:** Spoiler warning blur & reveal toggle, 3D Arc showcase touch swipe / arrow key navigation, AJAX review like counter (no refresh), user notification bell & AJAX mark-read, HTML5 `<datalist>` auto-suggestions and instant filter auto-submit.
- **Defect Log:** Documents 3 identified defects and resolutions (Navbar Genres outside-click listener, mobile 390px header clipping, and Review Like page reload collapsing Show More/Less).

---

## 5. Conclusions & Future Recommendations
MovieReview successfully transforms the COMP1841 Jokes CRUD foundation into a secure, responsive, and production-ready film review platform meeting all assessed requirements and extending them with RBAC, automated moderation, real Gmail SMTP delivery, and GDPR cookie consent auditing. Future recommendations include integrating an external movie metadata API (such as TMDB), adding email verification and password-reset tokens over the existing `MailService`, and introducing server-side rate limiting with automated PHPUnit regression tests.

---

## 6. Harvard References
- Information Commissioner's Office (ICO) (2024) *Guidance on the use of cookies and similar technologies*. Available at: https://ico.org.uk/for-organisations/direct-marketing-and-privacy-and-electronic-communications/guide-to-pecr/cookies-and-similar-technologies/ (Accessed: 27 November 2026).
- OWASP Foundation (2023) *Cross-Site Request Forgery (CSRF) Prevention Cheat Sheet*. Available at: https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html (Accessed: 27 November 2026).
- PHP Group (2024) *PHP Manual: PHP Data Objects (PDO) and Prepared Statements*. Available at: https://www.php.net/manual/en/book.pdo.php (Accessed: 27 November 2026).
- W3C (2023) *Web Content Accessibility Guidelines (WCAG) 2.1*. Available at: https://www.w3.org/TR/WCAG21/ (Accessed: 27 November 2026).
- W3Schools (2024) *Accessibility Tutorial*. Available at: https://www.w3schools.com/accessibility/index.php (Accessed: 27 November 2026).

---

## Appendix A: Core Code Explanation
- **A.1 Database Connection via PHP PDO (`config/db.php`):** Persistent PDO instance, strict error mode (`ERRMODE_EXCEPTION`), and UTF-8 charset.
- **A.2 Front Controller Routing & RBAC Guard (`index.php`):** Central switch routing, route guards protecting administrative endpoints.
- **A.3 Multi-Table Relational Joins:** `JOIN`, `LEFT JOIN`, `GROUP_CONCAT` for multi-genre mapping and aggregated star ratings.
- **A.4 Admin CRUD, CSRF Protection & Safe Image Upload:** Cryptographic token generation (`bin2hex(random_bytes(32))`), validation (`hash_equals()`), extension whitelisting, and `uploads/` isolation.
- **A.5 Secure Authentication & Multi-Tier Content Moderation:** `PASSWORD_BCRYPT` implementation and the 3-stage `ModerationService` pipeline (Fast regex, Gemini AI toxicity scoring, and offline heuristic valence scoring).
- **A.6 Zero-Dependency Gmail SMTP Mailer (`services/MailService.php`):** Native socket handshake, STARTTLS negotiation, Base64 authentication, and multipart HTML email formatting.
- **A.7 GDPR Cookie Consent & Audit Logging (`controllers/cookie_controller.php`):** Cookie categorisation, HTTP `Max-Age=0` expiration headers, and database audit insertion with SHA-256 hashed IP addresses.
"""

with open(md_path, "w", encoding="utf-8") as f:
    f.write(enriched_md)

print("Successfully written updated COMP1841_Coursework_Report.md! Length:", len(enriched_md))

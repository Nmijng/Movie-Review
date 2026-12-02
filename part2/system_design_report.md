# System Architecture & Design Specification Report
**Module:** COMP1841 Web Programming 1  
**Project:** MovieReview Relational CRUD & Community Platform  
**Academic Year:** 2026/2027 Term 1  
**Author Role:** Greenwich IT Solutions Consultant  
**Stack:** PHP 8.x (PDO Prepared Statements), MySQL (InnoDB, 3NF), HTML5 / CSS3 / JavaScript  

---

## 1. Introduction & Theme Rationale

The web application was conceptualised and developed to fulfill the requirements of the COMP1841 summative assessment. While the laboratory tutorial series developed a fundamental "Jokes" CRUD system, this project repurposes and substantially expands that foundational architecture into a fully featured **Film Review and Cinema Discovery Platform (MovieReview)**. 

### Rationale for the Chosen Theme
The film review domain was selected because it presents rich relational database modeling challenges and real-world business utility:
1. **Relational Depth:** Movies naturally relate to genres (1:N), user authors (1:N), community bookmarks (M:N favorites and watchlists), discussion comments (1:N), and review upvotes (M:N).
2. **Media and Content Variety:** Managing poster artwork uploads (`uploads/`), multi-line synopses, numerical star scoring, YouTube trailer embeds, and spoiler management reflects modern media portal engineering.
3. **Multi-Tier User Workflows:** Distinct operational tiers are required for public cinephiles (catalog discovery), authenticated members (review submissions, personal profiles, social bookmarking), and administrators (CRUD operations, editorial moderation, and contact enquiries).

---

## 2. Entity Relationship Diagram (ERD) & Schema Analysis

The database (`movie_reviews_db`) is implemented using MySQL's **InnoDB** storage engine to guarantee full ACID transactional compliance, row-level locking, and strict foreign key referential integrity.

### 2.1 Visual ERD (Vector Architecture)
A vector rendering is maintained in [`part2/erd/erd_diagram.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/erd/erd_diagram.svg), and an interactive browser viewer is accessible at [`part2/erd/erd_viewer.html`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/erd/erd_viewer.html).

```mermaid
erDiagram
    GENRES ||--o{ MOVIE_GENRES : "categorises (1:N)"
    MOVIES ||--o{ MOVIE_GENRES : "categorised_in (1:N)"
    GENRES ||--o{ USER_FAVORITE_GENRES : "preferred_in (1:N)"
    USERS ||--o| USER_PROFILES : "owns (1:1)"
    USERS ||--o{ USER_FAVORITE_GENRES : "prefers (1:N)"
    USERS ||--o{ SUBMITTED_REVIEWS : "authors (1:N)"
    MOVIES ||--o{ SUBMITTED_REVIEWS : "receives (1:N)"
    USERS ||--o{ MOVIE_FAVORITES : "favorites (M:N)"
    MOVIES ||--o{ MOVIE_FAVORITES : "favorited_by (M:N)"
    USERS ||--o{ MOVIE_WATCHLIST : "watchlists (M:N)"
    MOVIES ||--o{ MOVIE_WATCHLIST : "watchlisted_by (M:N)"
    USERS ||--o{ REVIEW_LIKES : "likes (M:N)"
    SUBMITTED_REVIEWS ||--o{ REVIEW_LIKES : "liked_by (M:N)"
    USERS ||--o{ REVIEW_COMMENTS : "posts (1:N)"
    SUBMITTED_REVIEWS ||--o{ REVIEW_COMMENTS : "has (1:N)"

    GENRES {
        int_unsigned genre_id PK "AUTO_INCREMENT"
        varchar genre_name UK "UNIQUE, NOT NULL"
    }

    MOVIE_GENRES {
        int_unsigned movie_id PK, FK "REFERENCES movies(movie_id) ON DELETE CASCADE"
        int_unsigned genre_id PK, FK "REFERENCES genres(genre_id) ON DELETE CASCADE"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    MOVIES {
        int_unsigned movie_id PK "AUTO_INCREMENT"
        varchar title "NOT NULL"
        text description "NULL"
        decimal rating "DECIMAL(3,1), CHECK 0.0 to 10.0"
        varchar image_path "Poster filename"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    USERS {
        int_unsigned user_id PK "AUTO_INCREMENT"
        varchar username UK "UNIQUE, NOT NULL"
        varchar password_hash "Bcrypt hash, NOT NULL"
        varchar email UK "UNIQUE, NOT NULL"
        varchar role "DEFAULT 'member', NOT NULL"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    USER_PROFILES {
        int_unsigned user_id PK, FK "REFERENCES users(user_id) ON DELETE CASCADE"
        varchar biography "NOT NULL DEFAULT ''"
        timestamp updated_at "ON UPDATE CURRENT_TIMESTAMP"
    }

    USER_FAVORITE_GENRES {
        int_unsigned user_id PK, FK "REFERENCES users(user_id) ON DELETE CASCADE"
        int_unsigned genre_id PK, FK "REFERENCES genres(genre_id) ON DELETE CASCADE"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    SUBMITTED_REVIEWS {
        int_unsigned review_id PK "UNSIGNED AUTO_INCREMENT"
        int_unsigned movie_id FK "REFERENCES movies(movie_id) ON DELETE CASCADE"
        int_unsigned user_id FK "REFERENCES users(user_id) ON DELETE CASCADE"
        varchar title "NOT NULL, max 120 chars"
        text content "NOT NULL"
        tinyint rating "UNSIGNED, 1 to 5 stars"
        varchar status "Pending | Accepted | Rejected"
        tinyint spoiler "0 or 1, DEFAULT 0"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
        timestamp updated_at "ON UPDATE CURRENT_TIMESTAMP"
    }

    MOVIE_FAVORITES {
        int_unsigned user_id PK, FK "REFERENCES users(user_id) ON DELETE CASCADE"
        int_unsigned movie_id PK, FK "REFERENCES movies(movie_id) ON DELETE CASCADE"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    MOVIE_WATCHLIST {
        int_unsigned user_id PK, FK "REFERENCES users(user_id) ON DELETE CASCADE"
        int_unsigned movie_id PK, FK "REFERENCES movies(movie_id) ON DELETE CASCADE"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    REVIEW_LIKES {
        int_unsigned user_id PK, FK "REFERENCES users(user_id) ON DELETE CASCADE"
        int_unsigned review_id PK, FK "REFERENCES submitted_reviews(review_id) ON DELETE CASCADE"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    REVIEW_COMMENTS {
        int_unsigned comment_id PK "UNSIGNED AUTO_INCREMENT"
        int_unsigned review_id FK "REFERENCES submitted_reviews(review_id) ON DELETE CASCADE"
        int_unsigned user_id FK "REFERENCES users(user_id) ON DELETE CASCADE"
        text content "NOT NULL"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    CONTACT_MESSAGES {
        int_unsigned message_id PK "AUTO_INCREMENT"
        varchar name "NOT NULL"
        varchar email "NOT NULL"
        text message "NOT NULL"
        tinyint is_read "TINYINT(1) DEFAULT 0"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }
```

### 2.2 Relational Normalisation Proof (12 Tables in Strict 3NF)
1. **First Normal Form (1NF):** Every table incorporates a distinct candidate or surrogate primary key. Each column contains only atomic, single values without repeating groups or multi-valued fields. User favorite genres and movie genres are decomposed into dedicated atomic junction tables (`user_favorite_genres` and `movie_genres`), eliminating comma-separated strings and multi-genre attribute repeating groups.
2. **Second Normal Form (2NF):** All tables satisfy 1NF. In junction tables with composite primary keys (`movie_genres`, `user_favorite_genres`, `movie_favorites`, `movie_watchlist`, `review_likes`), non-key attributes (such as `created_at`) depend entirely on the concatenated composite key rather than any individual subset of attributes.
3. **Third Normal Form (3NF):** No transitive dependencies exist between non-key attributes. Movie genre relationships are isolated in `movie_genres (movie_id, genre_id)` and genre definitions in `genres (genre_id, genre_name)`. User relationships reference surrogate `user_id` PK/FKs rather than natural username strings, isolating authentication details and eliminating string cascading update anomalies.
4. **Schema Pruning (`app_settings` Removal):** The unreferenced utility table `app_settings` was eliminated to achieve a streamlined, purposeful 12-table relational schema with zero dead-weight entities.
5. **Dual Rating Scale Design & 3NF Integrity:**
   - **Editorial / Critic Rating (`movies.critic_rating`):** A decimal attribute (`DECIMAL(3,1) CHECK (critic_rating BETWEEN 0.0 AND 10.0)`) entered by editorial staff upon film creation. As an independent, intrinsic property of the film authored during catalog insertion, it depends directly on `movie_id` and satisfies 3NF and BCNF.
   - **Community User Rating (`submitted_reviews.rating`):** A 5-star integer score (`TINYINT UNSIGNED CHECK (rating BETWEEN 1 AND 5)`) authored by individual members. The overall community score is dynamically aggregated via SQL (`AVG(rating)` on accepted reviews), preventing data redundancy or update anomalies.
   - **Equivalence & Conversion:** If required for ranking comparison, `Score_10 = Community_Stars_5 * 2.0`. On the user interface, both scores are displayed side-by-side (`Critic Score: 9.6/10 | Community: 4.8/5.0`) to provide both expert criticism and crowd wisdom.

### 2.3 Referential Integrity & Deletion Rules
- **Genres ↔ Movie Genres (`ON DELETE CASCADE`):** The junction table `movie_genres` enforces foreign key cascade deletion with both `movies` and `genres`. When a genre or movie is deleted, its associations in `movie_genres` are automatically cleaned up without leaving orphan rows.
- **Parent ↔ Child Cascades (`ON DELETE CASCADE`):** When a user or movie is deleted, associated user reviews, watchlist entries, bookmarks, comments, likes, and profile extensions are purged automatically through 15 active foreign key constraints to prevent orphan records.

---

## 3. Navigation Diagram & User Flow Architecture

The platform implements a **Front Controller Design Pattern** routed through `index.php?action=<action_name>`.

### 3.1 Visual Navigation Hierarchy
A vector diagram is maintained in [`part2/navigation/navigation_diagram.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/navigation/navigation_diagram.svg), and an interactive browser viewer is accessible at [`part2/navigation/navigation_viewer.html`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/navigation/navigation_viewer.html).

```mermaid
flowchart TD
    PublicEntry([Browser Request]) --> Router[index.php Front Controller]

    subgraph PUBLIC ["🌐 Public Tier"]
        Router --> Home["Home (action=home)"]
        Router --> Catalog["Catalog (action=movies)"]
        Router --> Discover["Discover (action=discover)"]
        Router --> Actors["Actors Directory (action=actors)"]
        Actors --> ActorDetail["Actor Profile (action=actor&id=X)"]
        Router --> Detail["Movie Detail (action=detail&id=X)"]
        Router --> Contact["Contact Form (action=contact)"]
        Router --> Login["Login (action=login)"]
        Router --> Register["Register (action=register)"]
    end

    subgraph MEMBER ["👤 Member Tier (Auth Session)"]
        Detail --> ReviewForm["Write Review (action=review&id=X)"]
        Detail --> Fav["Toggle Favorite (POST action=toggleFavorite)"]
        Detail --> Watch["Toggle Watchlist (POST action=toggleWatchlist)"]
        Detail --> Like["Like Review (POST action=toggleReviewLike)"]
        Detail --> Comment["Comment (POST action=addReviewComment)"]
        Detail --> SelfDelRev["Delete Own Review (POST deleteSubmittedReview)"]
        Detail --> SelfDelCom["Delete Own Comment (POST deleteReviewComment)"]
        Home --> Account["Account Profile & Dashboard (action=account)"]
        Account --> UpdateBio["Save Bio (POST save_profile)"]
        Account --> DelAcc["Delete Own Review/Comment (from=account)"]
        Home --> Logout["Logout (action=logout)"]
    end

    subgraph ADMIN ["🛡️ Administrator Tier (username === 'admin')"]
        Catalog --> AddMovie["Add Movie (action=add)"]
        Detail --> EditMovie["Edit Movie (action=edit&id=X)"]
        Catalog --> DeleteMovie["Delete Movie (POST action=delete + CSRF)"]
        Home --> Moderation["Review Moderation (action=manageReviews)"]
        Moderation --> AcceptRev["Accept Review (action=acceptReview)"]
        Moderation --> RejectRev["Reject Review (action=rejectReview)"]
        Moderation --> DelRev["Delete Review (action=deleteSubmittedReview)"]
        Detail --> DelComment["Delete Comment (POST action=deleteReviewComment)"]
        Home --> Messages["Contact Messages (action=messages)"]
    end
```

### 3.2 Security Gates & Access Control
- **Authentication Guard:** If an unauthenticated guest requests member endpoints (e.g., `action=account`, `action=review`), the front controller executes an immediate redirection to `action=login`.
- **Administrative Role Enforcement:** The `AuthController::isAdmin()` method validates that the active session user has `role === 'admin'` (with backward-compatible support for designated admin usernames). Unauthorised attempts to access administrative pages trigger a redirection to `action=movies`.
- **Ownership Authorization Guard for Self-Deletion:** Regular authenticated members can permanently delete their own reviews (`action=deleteSubmittedReview`) and discussion comments (`action=deleteReviewComment`). The controller strictly validates that `(int)$existing['user_id'] === (int)$userId` before executing deletion, while administrators retain full moderation deletion privileges across all content.
- **CSRF Protection:** Mutative actions (such as movie deletion) generate and require a cryptographically secure token (`$_SESSION['csrf_token']`) validated via `hash_equals()`.
- **Mobile Responsive Navigation:** On viewports below 768px, the primary horizontal navbar automatically collapses into a responsive hamburger drawer, ensuring that site-wide links (`Home`, `Movies`, `Discover`, `Actors`, `Contact`) remain completely accessible without overflow or truncation.

---

## 4. UI/UX Wireframe Specifications

Wireframe designs were developed following modern human-computer interaction (HCI) standards and responsive design conventions. The interface utilizes a modern **Cinema Dark Theme** with high-contrast obsidian background (`#0b0f19`), elevated card surfaces (`#111827`), and vibrant cinema rose/pink accents (`#f43f5e` / `#e11d48`).

Vector blueprints are available at:
- Desktop: [`part2/wireframes/wireframes_desktop.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/wireframes/wireframes_desktop.svg)
- Mobile: [`part2/wireframes/wireframes_mobile.svg`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/wireframes/wireframes_mobile.svg)
- Interactive Viewer: [`part2/wireframes/wireframes_viewer.html`](file:///C:/xampp/htdocs/COMP1841/coursework/part2/wireframes/wireframes_viewer.html)

### 4.1 Comprehensive Screen Wireframe Specifications (8 Desktop + Mobile)

#### 1. Home / Portal Page (`action=home`)
- **Hero Display:** Features a prominent 16:9 cinema backdrop, film synopsis, critic rating score (9.6/10), trailer modal launcher, and direct watchlist bookmarking.
- **Featured 6 Highlights:** Exactly 6 curated film cards in a structured responsive grid showing poster thumbnails, titles, critic scores, and direct detail links.
- **Classic Cinema Retrospective (Section 3):** Showcases legendary catalog titles with synopses, critic ratings, and pink theme styling, replacing redundant bottom sections.
- **Recent Community Voice:** Showcases recent accepted reviews with reviewer handle, 5-star rating, submission date, excerpt, and like/comment counters.

#### 2. Movie Catalog & Filtering (`action=movies`) [Administrator View]
- **Management Banner:** Prominent indicator verifying administrator view with full management controls active.
- **Filter Controls:** Inline search input for title and description keywords, dynamic genre select dropdown populated from MySQL, sorting selector (highest rated, title A-Z, release year), and filter/reset buttons.
- **Catalog Grid:** Responsive 8-item cards with poster artwork, editorial score, and "View Detail" links.
- **Administrative Toolbar & Controls:** Conditional `+ Add New Movie`, `Manage Reviews`, and `Messages` navigation buttons, plus inline `[Edit]` and `[Del]` buttons (omitted for public visitors).

#### 3. Movie Detail & Community Review Desk (`action=detail&id=X`)
- **Overview Area:** Dual-column presentation featuring portrait poster artwork, YouTube trailer trigger, genre metadata, and media type.
- **Cast & Characters Section:** Dedicated horizontal row displaying main actors and character roles with direct links to actor filmographies.
- **Dual Rating Presentation:** Side-by-side display of Critic Score (0.0 to 10.0 scale) and Community Rating (1.0 to 5.0 stars across user submissions).
- **Interactive Actions:** One-click toggle buttons for favorites and watchlists with live state indication, plus a direct "Write Review" trigger.
- **Review Breakdown:** Visual horizontal percentage bars displaying rating distribution across 1 to 5 stars.
- **Verified Discussion Feed:** Approved community reviews displaying reviewer handle, star rating, verified badge, likes count, threaded comments, and admin comment removal controls (`action=deleteReviewComment`). Review authors and administrators are equipped with a red `[Delete Review]` button with JavaScript confirmation alert (`confirm()`). Internal moderation status badges are concealed from public visitors.

#### 4. Add / Edit Movie Form (`action=add` / `action=edit&id=X`)
- **Input Controls:** Accessible labeled inputs with HTML5 `required` constraints, dynamic genre category dropdown, synopsis textarea, and explicit Critic Rating input on a 0.0 to 10.0 scale.
- **Poster Handling:** Drag-and-drop file upload input with client and server MIME validation (JPG, PNG, WebP up to 5MB) into the `uploads/` directory.
- **Security:** Hidden CSRF token field embedded in the form payload and validated via `hash_equals()`.

#### 5. Authentication & Registration Modal (`action=login` / `action=register`)
- **Tabbed Modal Interface:** Seamless switching between "Sign In" and "Create Account" views.
- **Credential Fields:** Username/Email input, password field, and remember-me checkbox.
- **Security & Feedback:** Bcrypt password verification, session error flash notifications on failure, and automatic session establishment upon success.

#### 6. Write Community Review Form (`action=review&id=X`)
- **Movie Reference:** Visual heading confirming the target film.
- **Rating Picker:** Interactive 1-to-5 star rating selector enforcing valid integer bounds.
- **Spoiler Shield:** Checkbox toggle flagging reviews that contain plot twists, blurring content for readers until clicked.
- **Review Content:** Mandatory review headline and content textarea with live character counter.
- **Moderation Workflow:** Informs user that submissions are saved as 'Pending' until reviewed by staff.

#### 7. Member Account Dashboard (`action=account`)
- **Profile Overview:** Member identity, registration timestamp, biography editor, and favorite genre multi-select chips (backed by `user_favorite_genres`).
- **Saved Items Tabs:** Direct tabbed access to personal Watchlist queue, Saved Favorites, and My Reviews history.
- **Submission History:** Displays user-submitted reviews with their current moderation state (**Accepted**, **Pending**, or **Rejected**).

#### 8. Review & Comment Moderation Desk (`action=manageReviews`)
- **Administrative Dashboard:** Metric KPI summary cards displaying total reviews, pending moderation count, accepted public reviews, and rejected submissions.
- **Moderation Table:** Filterable review queue with single-click administrative buttons to **Accept**, **Reject**, or permanently **Delete** submitted records.
- **Comment Moderation Sub-Desk:** Allows administrators to inspect and purge inappropriate threaded discussion replies (`action=deleteReviewComment`).

#### 9. Mobile Responsive Blueprint (375px Viewport)
- **Adaptations:** Collapsible off-canvas hamburger navigation, touch-friendly 44px+ action buttons, stacked single-column film cards, and a sticky mobile bottom navigation bar (Home, Catalog, Favorites, Account).

---

## 5. Accessibility, Technical Standards & Compliance

1. **Accessibility Standards (WCAG 2.1 AA):**
   - Text elements maintain greater than 4.5:1 contrast against dark background surfaces.
   - All interactive controls have accessible names via `aria-label` or explicit `<label>` bindings.
   - Dynamic states utilize semantic ARIA attributes (e.g. `aria-current="page"`, `aria-expanded`).
2. **Input Validation:**
   - Client-side: HTML5 attributes (`required`, `min`, `max`, `pattern`, `type="email"`).
   - Server-side: Comprehensive sanitisation and validation in PHP controllers with user feedback via session flash alerts.
3. **Security Standards:**
   - SQL Injection Prevention: Exclusively utilizes **PHP PDO prepared statements** with bound parameters.
   - Password Hashing: Implements standard **Bcrypt** hashing via PHP `password_hash()` and `password_verify()`.
   - CSRF Guard: Implements cryptographically secure tokens on critical state-modifying POST requests.

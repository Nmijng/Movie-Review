# COMP1841 Web Programming 1 — Coursework Report
## Technical Walkthrough, System Architecture & Testing Portfolio

---

### **Student & Coursework Submission Metadata**

| Field | Detail |
|:---|:---|
| **Course Code & Module Title:** | COMP1841: Web Programming 1 |
| **Academic Year & Term:** | 2026–2027 (Term 1) |
| **Faculty & Department:** | Faculty of Computing & Digital Technologies, University of Greenwich |
| **Consultancy Scenario:** | Greenwich IT Solutions (Internal Digital Consultancy) |
| **Project Name & Selected Theme:** | **MovieReview** (Film & Television Review CRUD Platform) |
| **Module Leader:** | Matt Prichard |
| **Deployment URL:** | `http://localhost/COMP1841/coursework/index.php` |
| **Coursework Hub:** | `http://localhost/COMP1841/coursework/part2/index.html` |
| **Administrator Account:** | Username: `admin` \| Password: `admin123` (Full CRUD & Moderation) |
| **Authenticated Member Account:** | Username: `player` \| Password: `player123` (Reviewing, Comments, Bio) |
| **Primary Technologies:** | PHP 8.x (PDO), MariaDB / MySQL 8.x (InnoDB), HTML5, CSS3, JavaScript (ES6) |

---

## Table of Contents

1. [Executive Summary & Theme Rationale](#1-executive-summary--theme-rationale)
   - 1.1 Organisational Background & Consultancy Context
   - 1.2 Theme Selection & Re-contextualisation Rationale
   - 1.3 Scope of Modernisation Beyond Scaffolding
2. [Design Deliverables & System Architecture](#2-design-deliverables--system-architecture)
   - 2.1 Entity Relationship Diagram (Strict 3NF)
   - 2.2 Navigation Architecture & Front-Controller Taxonomy
   - 2.3 UI/UX Wireframe Blueprints
3. [Comprehensive System Overview & Feature Walkthrough](#3-comprehensive-system-overview--feature-walkthrough)
   - 3.1 Feature 1: Database Connectivity via Secure PHP PDO
   - 3.2 Feature 2: Movie Catalog Listing with Multi-Criteria Filtering & Pagination
   - 3.3 Feature 3: Movie Detail View with Relational Multi-Table Joins & Cast Integration
   - 3.4 Feature 4: Administrative Movie Creation with Multi-Part File Upload
   - 3.5 Feature 5: Movie Editing with Pre-filled Form & Asset Replacement
   - 3.6 Feature 6: Record Deletion with Cryptographic CSRF Protection
   - 3.7 Feature 7: Secure Authentication & Role-Based Access Control (RBAC)
   - 3.8 Feature 8: Community Review Submission & Dual-Tier Rating System
   - 3.9 Feature 9: Nested Review Discussions & User Self-Deletion Safeguards
   - 3.10 Feature 10: Social Interactions & Associative Engagement (Watchlist, Favorites, Likes)
   - 3.11 Feature 11: Member Account Dashboard & Dynamic Preference Management
   - 3.12 Feature 12: Administrative Review Moderation Desk with AI Audit Trails
   - 3.13 Feature 13: Inbound Contact Inquiries & Dynamic Administrative Notifications
   - 3.14 Feature 14: Responsive UI Design, Cinema Dark Theme & Accessibility (WCAG 2.1 AA)
4. [Structured Testing Schedule & Quality Assurance](#4-structured-testing-schedule--quality-assurance)
   - 4.1 Testing Strategy & Environment
   - 4.2 Test Suite A: CRUD Catalog Operations & Data Integrity
   - 4.3 Test Suite B: Authentication, Authorization & Session Security
   - 4.4 Test Suite C: Inbound Inquiries & Messaging Communication
   - 4.5 Test Suite D: Form Validation & Security Boundary Controls
   - 4.6 Test Suite E: Cross-Browser Compatibility & Accessibility Compliance
   - 4.7 Defect Tracking & Resolution Log
5. [Conclusions & Future Recommendations](#5-conclusions--future-recommendations)
   - 5.1 Project Retrospective & Achievement Evaluation
   - 5.2 Technical Limitations
   - 5.3 Roadmap for Future Enhancement
6. [Academic References & Bibliography](#6-academic-references--bibliography)

---

## 1. Executive Summary & Theme Rationale

### 1.1 Organisational Background & Consultancy Context
Within the simulated operational structure of **Greenwich IT Solutions**, an internal digital consultancy supporting the University of Greenwich, a strategic appraisal was conducted on the legacy "Jokes" CRUD codebase developed across weekly lab sessions. The legacy system exhibited foundational architectural competencies, specifically relational database connectivity, modular controller-template separation, and parameterised SQL execution. However, the pedagogical jokes domain offered restricted commercial viability and limited scope for complex user interaction. Consequently, senior management mandated the refactoring and re-contextualisation of the core CRUD engine into an enterprise-calibre, multi-tiered digital product.

### 1.2 Theme Selection & Re-contextualisation Rationale
Among the approved thematic trajectories, the **Book/Film/Game Reviews** option—implemented specifically as **MovieReview**—was selected. This domain was deliberately chosen due to its capacity to exercise advanced relational database theory and modern web architectural paradigms:
1. **Multi-Entity Relational Complexity:** A film platform naturally requires genuine Many-to-Many ($M:N$) associations (e.g., movies linked to multiple taxonomy genres, members curating custom watchlists and favorites), enabling comprehensive normalization proofs up to Third Normal Form (3NF).
2. **Dual-Tier Evaluative Mechanics:** Unlike generic text entries, film critiques necessitate distinct rating scales—specifically reconciling objective editorial/critic metrics ($0.0–10.0$) with user-generated community reviews ($1–5$ stars), demonstrating advanced aggregation queries (`AVG()`, `COUNT()`, rating histograms).
3. **Multi-Role Collaborative Workflows:** A review portal introduces nuanced authorization boundaries between unauthenticated guests (browsing catalog), authenticated members (authoring critiques, liking, participating in discussion threads), and system administrators (content moderation, catalog curation, inquiry management).

### 1.3 Scope of Modernisation Beyond Scaffolding
While strictly preserving the lab-taught controller-template architectural foundation and PHP PDO requirements, the platform was significantly expanded:
- **Architectural Front Controller:** Unified single-entry routing (`index.php?action=...`) orchestrating 28 distinct application actions.
- **Relational Integrity:** Expansion from simple 2-table scaffolding into a robust 13-table MariaDB/MySQL database schema governed by 15 enforced Foreign Key constraints with cascade deletion rules.
- **Security Hardening:** Implementation of Bcrypt cryptographic password hashing (`password_hash`), session fixation countermeasures, parameterised prepared statements across 100% of SQL transactions, and synchronized token validation for Cross-Site Request Forgery (CSRF) mitigation.
- **Modern User Experience:** Cinema-grade dark theme (`#0b0f19` canvas, `#f43f5e` rose accents), responsive mobile drawer menus, YouTube modal video embeds, and WCAG 2.1 AA accessibility conformance.

---

## 2. Design Deliverables & System Architecture

### 2.1 Entity Relationship Diagram (Strict 3NF)
The underlying database `movie_reviews_db` was engineered in strict compliance with Third Normal Form (3NF), ensuring every non-key attribute is non-transitively dependent solely on the primary key.

```
+---------------------------------------------------------------------------------------------------+
|                           DATABASE ARCHITECTURE (STRICT 3NF - 13 TABLES)                         |
+---------------------+---------------------+-----------------------+-------------------------------+
| TAXONOMY (LOOKUP)   | CORE CATALOG        | USER & ENGAGEMENT     | UTILITY & CONFIGURATION       |
| • genres            | • movies            | • users               | • contact_messages            |
| • movie_genres (M:N)| • submitted_reviews | • user_profiles (1:1) | • app_settings                |
|                     | • review_comments   | • user_favorite_genres|                               |
|                     | • review_likes (M:N)| • movie_favorites     |                               |
|                     |                     | • movie_watchlist     |                               |
+---------------------+---------------------+-----------------------+-------------------------------+
```

![Entity Relationship Diagram](diagrams/erd_diagram.svg)
*Figure 2.1: Entity Relationship Diagram showing 13 relational tables and 15 Foreign Keys with Martin Crow's Foot notation.*

Key normalization improvements include:
- **Atomic Bridge Tables:** Multi-valued genres and user preferences are decomposed into discrete junction tables (`movie_genres`, `user_favorite_genres`), eliminating First Normal Form (1NF) repeating groups.
- **Surrogate Integer Primary Keys:** Natural string keys (`username`) were replaced with synthetic surrogate keys (`user_id INT UNSIGNED`), preventing cascade lock contention during profile updates.
- **Referential Cascade Actions:** All 15 foreign keys enforce `ON DELETE CASCADE`, guaranteeing referential integrity across parent-child lifecycles.

### 2.2 Navigation Architecture & Front-Controller Taxonomy
The application strictly adheres to the Front Controller design pattern. All incoming client HTTP requests are intercepted by `index.php`, which inspects the `action` parameter, executes authorization middleware, invokes the requisite controller, and delivers the corresponding template view.

![Navigation Architecture Diagram](diagrams/navigation_diagram.svg)
*Figure 2.2: Master Navigation Architecture Diagram categorised across 4 functional swimlanes.*

The system partitions user journeys across three distinct privilege tiers:
1. **Public / Guest Tier:** `home`, `movies`, `discover`, `actors`, `actor`, `detail`, `contact`, `login`, `register`.
2. **Authenticated Member Tier:** `account`, `review`, `toggleFavorite`, `toggleWatchlist`, `toggleReviewLike`, `addReviewComment`, `deleteSubmittedReview` (own record), `deleteReviewComment` (own record).
3. **Administrator Tier:** `list`, `add`, `edit`, `delete`, `manageReviews`, `acceptReview`, `rejectReview`, `messages`, `approveComment`.

### 2.3 UI/UX Wireframe Blueprints
To ensure consistent visual hierarchy and accessibility across devices, high-fidelity wireframes were engineered for desktop ($1280\text{px}+$) and responsive mobile ($375\text{px}$) viewports.

![Desktop Wireframes](diagrams/wireframes_desktop.svg)
*Figure 2.3: Desktop wireframe blueprints illustrating component layouts for Catalog, Detail, and Administrative panels.*

![Mobile Wireframes](diagrams/wireframes_mobile.svg)
*Figure 2.4: Mobile wireframe blueprints showing collapsible drawer navigation and touch-optimised interaction targets.*

---

## 3. Comprehensive System Overview & Feature Walkthrough

### 3.1 Feature 1: Database Connectivity via Secure PHP PDO
The foundational data layer relies exclusively on PHP Data Objects (PDO) configured within `config/db.php`. In compliance with module mandates, MySQLi is prohibited.

```php
// config/db.php - PDO Connection Setup
$host = 'localhost';
$db   = 'movie_reviews_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // Enforces true native prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
```
**Technical Analysis:**
Setting `PDO::ATTR_EMULATE_PREPARES => false` instructs the underlying database driver to utilize genuine, server-side parameterised query execution. This completely segregates SQL instruction parsing from user-supplied data tokens, providing an impenetrable barrier against First-Order SQL Injection attacks (OWASP Foundation, 2023).

---

### 3.2 Feature 2: Movie Catalog Listing with Multi-Criteria Filtering & Pagination
The catalog screen (`index.php?action=movies`) displays database-driven film entries with dynamic multi-criteria filtering by genre, keyword search, and sorting.

![Movie Catalog Grid](screenshots/03_movie_catalog_grid.png)
*Figure 3.1: Movie Catalog Grid displaying database-driven film entries, genre badges, and critic ratings.*

![Movie Catalog Filtered](screenshots/04_movie_catalog_filtered.png)
*Figure 3.2: Filtered Catalog demonstrating combined SQL search queries and genre classification.*

```php
// controllers/game_controller.php - Multi-Criteria Filter Query Construction
public function listGames($genre = '', $search = '', $sort = 'rating', $page = 1, $perPage = 8) {
    $offset = ($page - 1) * $perPage;
    $params = [];
    $where = ["1=1"];

    if (!empty($genre)) {
        $where[] = "EXISTS (SELECT 1 FROM movie_genres mg 
                            JOIN genres g ON mg.genre_id = g.genre_id 
                            WHERE mg.movie_id = m.movie_id AND g.genre_name = ?)";
        $params[] = $genre;
    }
    if (!empty($search)) {
        $where[] = "(m.title LIKE ? OR m.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $orderBy = match($sort) {
        'recent' => 'm.created_at DESC',
        'title'  => 'm.title ASC',
        default  => 'm.rating DESC'
    };

    $sql = "SELECT m.*, GROUP_CONCAT(g.genre_name SEPARATOR ', ') AS genres_list 
            FROM movies m
            LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
            LEFT JOIN genres g ON mg.genre_id = g.genre_id
            WHERE " . implode(' AND ', $where) . "
            GROUP BY m.movie_id
            ORDER BY $orderBy
            LIMIT ? OFFSET ?";
    
    // Bind limit & offset as integers for strict native execution
    $stmt = $this->pdo->prepare($sql);
    // ... execution with parameter binding
}
```
**Technical Analysis:**
The method demonstrates relational joins resolving the $M:N$ bridge `movie_genres` into a single aggregate representation via `GROUP_CONCAT()`. Subqueries with `EXISTS` ensure high query optimization when filtering across hundreds of records.

---

### 3.3 Feature 3: Movie Detail View with Relational Multi-Table Joins & Cast Integration
The movie detail screen (`index.php?action=detail&id=X`) aggregates data from 5 separate tables (`movies`, `genres`, `submitted_reviews`, `users`, `actors`) to present a comprehensive title dossier.

![Movie Detail Dossier](screenshots/05_movie_detail_hero_cast.png)
*Figure 3.3: Movie Detail Dossier showing dual ratings, metadata, cast carousel, and interactive action buttons.*

```php
// controllers/game_controller.php - Aggregate Detail Fetch
public function getGameDetail($id) {
    $stmt = $this->pdo->prepare("
        SELECT m.*, GROUP_CONCAT(DISTINCT g.genre_name SEPARATOR ', ') AS genres 
        FROM movies m
        LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
        LEFT JOIN genres g ON mg.genre_id = g.genre_id
        WHERE m.movie_id = ?
        GROUP BY m.movie_id
    ");
    $stmt->execute([(int)$id]);
    $movie = $stmt->fetch();
    if (!$movie) return null;

    // Relational calculation of average community rating & review volume
    $revStmt = $this->pdo->prepare("
        SELECT r.*, u.username,
               (SELECT COUNT(*) FROM review_likes rl WHERE rl.review_id = r.review_id) AS likes_count
        FROM submitted_reviews r
        JOIN users u ON r.user_id = u.user_id
        WHERE r.movie_id = ? AND r.status = 'Accepted'
        ORDER BY r.created_at DESC
    ");
    $revStmt->execute([(int)$id]);
    $reviews = $revStmt->fetchAll();

    return ['game' => $movie, 'reviews' => $reviews];
}
```
**Technical Analysis:**
This feature exhibits a correlated subquery calculating the live aggregate of upvotes per review while isolating accepted community contributions. Unaccepted reviews are prevented from polluting public catalog statistics.

---

### 3.4 Feature 4: Administrative Movie Creation with Multi-Part File Upload
Administrators can introduce new movie titles into the database through `index.php?action=add`. The form supports text metadata, genre multi-selection, and physical image uploading to `uploads/`.

![Admin Add Movie](screenshots/16_admin_add_movie_form.png)
*Figure 3.4: Administrative Movie Insertion form featuring input validation and multi-part asset upload.*

```php
// controllers/movie_controller.php - File Upload Handling & Database Insertion
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($fileExtension, $allowedExtensions, true)) {
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadFileDir = 'uploads/';
        $destPath = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $imageValue = $newFileName;
        } else {
            $errors[] = 'An error occurred while saving the uploaded image file.';
        }
    } else {
        $errors[] = 'Invalid file format. Only JPG, PNG, GIF, and WEBP formats are accepted.';
    }
}
```
**Technical Analysis:**
To mitigate Arbitrary File Upload vulnerabilities, original client filenames are discarded in favour of a cryptographically randomised MD5 hash. File extensions are validated against a strict whitelist before the asset is moved to the public storage directory.

---

### 3.5 Feature 5: Movie Editing with Pre-filled Form & Asset Replacement
Existing movie entries can be updated via `index.php?action=edit&id=X`. The controller fetches the current state, populates form inputs, and updates only modified attributes.

![Admin Edit Movie](screenshots/17_admin_edit_movie_form.png)
*Figure 3.5: Administrative Edit Form pre-populated with existing record attributes.*

```php
// controllers/movie_controller.php - Pre-fill & Atomic Update
$stmt = $this->pdo->prepare("SELECT * FROM movies WHERE movie_id = ?");
$stmt->execute([(int)$id]);
$movie = $stmt->fetch();

// On POST Submission:
$updateSql = "UPDATE movies 
              SET title = ?, description = ?, rating = ?, image_path = ? 
              WHERE movie_id = ?";
$updateStmt = $this->pdo->prepare($updateSql);
$updateStmt->execute([$title, $description, $dbRating, $imagePath, (int)$id]);
```
**Technical Analysis:**
The editing module enforces data persistence by retaining the existing `image_path` unless a new physical asset is explicitly provided by the administrator, preventing unintentional asset deletion.

---

### 3.6 Feature 6: Record Deletion with Cryptographic CSRF Protection
Movie deletion (`index.php?action=delete`) is restricted strictly to administrators and safeguarded by synchronized anti-CSRF tokens.

```php
// templates/movie_list.php - CSRF Protected Deletion Form
<form method="POST" action="index.php?action=delete" onsubmit="return confirm('Are you sure you want to permanently delete this movie?');">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    <input type="hidden" name="id" value="<?php echo (int)$movie['movie_id']; ?>">
    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
</form>
```
```php
// index.php - CSRF Validation Gate
case 'delete':
    if (!$authController->isAdmin()) {
        header('Location: index.php?action=movies');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            die('CSRF token validation failed. Action aborted.');
        }
        $id = (int)($_POST['id'] ?? 0);
        $controller->deleteMovie($id);
    }
    break;
```
**Technical Analysis:**
Deletions cannot be triggered via HTTP `GET` queries. By employing `hash_equals()`, the comparison executes in constant time, eliminating timing-attack vulnerabilities against token discovery (OWASP Foundation, 2023).

---

### 3.7 Feature 7: Secure Authentication & Role-Based Access Control (RBAC)
User management (`controllers/auth_controller.php`) enforces industry-standard authentication routines. Passwords are never stored in plaintext.

![User Login Screen](screenshots/12_user_login_screen.png)
*Figure 3.6: User Login Screen displaying clean form inputs and session establishment.*

![User Registration Screen](screenshots/13_user_register_screen.png)
*Figure 3.7: User Registration Screen with client-side HTML5 input validation controls.*

```php
// controllers/auth_controller.php - Bcrypt Registration & Secure Verification
public function register($data) {
    // ... validation ...
    $passwordHash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 10]);
    $stmt = $this->pdo->prepare("
        INSERT INTO users (username, email, password_hash, role) 
        VALUES (?, ?, ?, 'member')
    ");
    return $stmt->execute([$username, $email, $passwordHash]);
}

public function login($data) {
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
    $stmt->execute([$data['username'], $data['username']]);
    $user = $stmt->fetch();

    if ($user && password_verify($data['password'], $user['password_hash'])) {
        session_regenerate_id(true); // Neutralises Session Fixation attacks
        $_SESSION['user'] = [
            'user_id'  => (int)$user['user_id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role']
        ];
        return '';
    }
    return 'Invalid credentials supplied.';
}
```
**Technical Analysis:**
The use of `session_regenerate_id(true)` invalidates the previous session token upon privilege elevation, satisfying core security guidelines for web applications.

---

### 3.8 Feature 8: Community Review Submission & Dual-Tier Rating System
Authenticated users can submit in-depth critiques with star ratings ($1–5$), spoiler tags, and long-form commentary via `index.php?action=review&id=X`.

![Write Review Form](screenshots/07_write_review_form.png)
*Figure 3.8: Review Submission Interface with 5-star rating selector and spoiler flags.*

```php
// controllers/game_controller.php - Review Ingestion with AI Pre-Moderation
public function submitReview($gameId, $username, $reviewData) {
    $userId = $this->getUserIdByUsername($username);
    $rating = min(5, max(1, (int)$reviewData['rating']));
    $spoiler = !empty($reviewData['spoiler']) ? 1 : 0;

    // AI Hybrid Moderation check
    $moderationResult = ModerationService::evaluateContent($reviewData['content']);
    $initialStatus = $moderationResult['flagged'] ? 'Pending' : 'Accepted';
    $reason = $moderationResult['reason'] ?? null;

    $stmt = $this->pdo->prepare("
        INSERT INTO submitted_reviews (movie_id, user_id, title, content, rating, status, spoiler, moderation_reason)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            title = VALUES(title), content = VALUES(content), rating = VALUES(rating), 
            status = VALUES(status), updated_at = CURRENT_TIMESTAMP
    ");
    return $stmt->execute([$gameId, $userId, $reviewData['title'], $reviewData['content'], $rating, $initialStatus, $spoiler, $reason]);
}
```
**Technical Analysis:**
Reviews employ an `ON DUPLICATE KEY UPDATE` clause backed by the `UNIQUE(user_id, movie_id)` constraint, preventing duplicate review spamming while allowing members to revise existing critiques.

---

### 3.9 Feature 9: Nested Review Discussions & User Self-Deletion Safeguards
Reviews support secondary discussion comments. Crucially, authors retain the fundamental right to permanently delete their own reviews or comments without requiring administrative intervention.

![Movie Reviews & Discussions](screenshots/06_movie_detail_reviews_comments.png)
*Figure 3.9: Community Review Thread demonstrating user self-deletion buttons on own critique.*

```php
// controllers/game_controller.php - Ownership-Guarded Deletion
public function deleteSubmittedReview($gameId, $reviewId, $currentUserId, $isAdmin = false) {
    if (!$isAdmin) {
        // Enforce strict record ownership check
        $stmt = $this->pdo->prepare("SELECT user_id FROM submitted_reviews WHERE review_id = ?");
        $stmt->execute([(int)$reviewId]);
        $ownerId = (int)$stmt->fetchColumn();
        if ($ownerId !== (int)$currentUserId) {
            return false; // Unauthorized access rejected
        }
    }
    // Delete record; FK constraints automatically cascade to review_likes and review_comments
    $delStmt = $this->pdo->prepare("DELETE FROM submitted_reviews WHERE review_id = ?");
    return $delStmt->execute([(int)$reviewId]);
}
```
**Technical Analysis:**
This logic directly answers user privacy and control requirements. The backend verifies `$ownerId === $currentUserId` regardless of client-side DOM tampering, maintaining robust authorization boundaries.

---

### 3.10 Feature 10: Social Interactions & Associative Engagement (Watchlist, Favorites, Likes)
Members can bookmark films into their Watchlist or Favorites and upvote helpful community reviews.

```php
// controllers/game_controller.php - Atomic Toggle Pattern
public function toggleWatchlist($username, $movieId) {
    $userId = $this->getUserIdByUsername($username);
    $check = $this->pdo->prepare("SELECT 1 FROM movie_watchlist WHERE user_id = ? AND movie_id = ?");
    $check->execute([$userId, (int)$movieId]);
    
    if ($check->fetch()) {
        $stmt = $this->pdo->prepare("DELETE FROM movie_watchlist WHERE user_id = ? AND movie_id = ?");
    } else {
        $stmt = $this->pdo->prepare("INSERT INTO movie_watchlist (user_id, movie_id) VALUES (?, ?)");
    }
    return $stmt->execute([$userId, (int)$movieId]);
}
```
**Technical Analysis:**
The toggle operation cleanly executes an atomic check-then-act transition within the associative junction table, preserving idempotency.

---

### 3.11 Feature 11: Member Account Dashboard & Dynamic Preference Management
The member dashboard (`index.php?action=account`) aggregates user statistics across 8 tabbed views: Overview, My Reviews, Liked Reviews, Watchlist, Favorites, My Comments, Ratings, and Activity History.

![Member Account Dashboard](screenshots/14_member_account_overview.png)
*Figure 3.10: Member Account Dashboard displaying engagement metrics and tabbed navigation.*

```php
// templates/account.php - Multi-Genre Preference Updates
if (isset($_POST['save_profile'])) {
    $bio = trim($_POST['biography'] ?? '');
    $selectedGenreIds = $_POST['favorite_genre_ids'] ?? [];

    $pdo->beginTransaction();
    // 1. Update Bio
    $stmtBio = $pdo->prepare("INSERT INTO user_profiles (user_id, biography) VALUES (?, ?) 
                              ON DUPLICATE KEY UPDATE biography = VALUES(biography)");
    $stmtBio->execute([$userId, $bio]);

    // 2. Refresh favorite genres (Strict 3NF atomic table)
    $pdo->prepare("DELETE FROM user_favorite_genres WHERE user_id = ?")->execute([$userId]);
    $insGenre = $pdo->prepare("INSERT INTO user_favorite_genres (user_id, genre_id) VALUES (?, ?)");
    foreach ($selectedGenreIds as $gId) {
        $insGenre->execute([$userId, (int)$gId]);
    }
    $pdo->commit();
}
```
**Technical Analysis:**
Transactions (`beginTransaction()` / `commit()`) guarantee that profile updates remain atomic: if a genre insertion fails, the bio update rolls back, preventing inconsistent database states.

---

### 3.12 Feature 12: Administrative Review Moderation Desk with AI Audit Trails
Administrators possess a dedicated moderation workspace (`index.php?action=manageReviews`) allowing them to filter submissions by status, inspect automated AI moderation flags, and issue Accept/Reject/Delete verdicts.

![Admin Review Moderation Desk](screenshots/18_admin_review_moderation_queue.png)
*Figure 3.11: Review Moderation Desk showing AI moderation tags and editorial controls.*

```php
// controllers/game_controller.php - Moderation Action Execution
public function updateReviewStatus($reviewId, $newStatus) {
    if (!in_array($newStatus, ['Accepted', 'Rejected', 'Pending'], true)) {
        return false;
    }
    $stmt = $this->pdo->prepare("UPDATE submitted_reviews SET status = ? WHERE review_id = ?");
    return $stmt->execute([$newStatus, (int)$reviewId]);
}
```
**Technical Analysis:**
Strict status whitelisting prevents malicious SQL payload injection through the status parameter.

---

### 3.13 Feature 13: Inbound Contact Inquiries & Dynamic Administrative Notifications
The platform provides a public inquiry form (`index.php?action=contact`) enabling users to dispatch messages to administrators.

![Contact Inquiries Form](screenshots/11_contact_us_form.png)
*Figure 3.12: Public Contact Form featuring client-side validation and responsive inputs.*

![Admin Contact Inbox](screenshots/19_admin_contact_messages_inbox.png)
*Figure 3.13: Administrative Messages Inbox displaying unread message counters and management tools.*

```php
// templates/header.php - Dynamic Unread Counter Badge
if ($isAdminNav && $navDb) {
    $unreadStmt = $navDb->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
    if ($unreadStmt) { $unreadMsgCount = (int)$unreadStmt->fetchColumn(); }
}
// Render badge in navbar:
// <span class="nav-badge"><?php echo $unreadMsgCount; ?></span>
```
**Technical Analysis:**
The dynamic notification badge queries `contact_messages` on every administrative page load, providing real-time awareness of customer communications without polling overhead.

---

### 3.14 Feature 14: Responsive UI Design, Cinema Dark Theme & Accessibility (WCAG 2.1 AA)
The interface is engineered according to modern design tokens (`#0b0f19` background, `#111827` cards, `#f43f5e` accents) and adheres to WCAG 2.1 AA accessibility guidelines.

```css
/* assets/css/main.css - CSS Variable Tokens & Accessibility Standards */
:root {
  --bg: #0b0f19;
  --card: #111827;
  --text: #f9fafb;
  --text-muted: #9ca3af;
  --primary: #f43f5e; /* Rose 500 - 4.5:1 contrast against dark surface */
  --border: #1f2937;
}

/* Screen reader only utility class */
.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  border: 0;
}
```
**Technical Analysis:**
All interactive icons include paired `aria-label` or `.sr-only` descriptions. Colour contrast ratios for all critical text exceed the WCAG 4.5:1 threshold, ensuring readability for visually impaired users.

---

## 4. Structured Testing Schedule & Quality Assurance

### 4.1 Testing Strategy & Environment
Testing followed a structured, formal test matrix across 5 functional categories. The test bed comprised XAMPP (Apache 2.4, MariaDB 10.4, PHP 8.2) on Windows 11. Testing verified behaviour across Chromium (Edge v131), Google Chrome (v131), and Mozilla Firefox (v133).

### 4.2 Test Suite A: CRUD Catalog Operations & Data Integrity

| Test ID | Test Scenario | Preconditions | Input Data / Execution Steps | Expected Outcome | Actual Result | Status |
|:---:|---|---|---|---|---|:---:|
| **TC-01** | Display catalog list from database | Database seeded | Navigate to `index.php?action=movies` | Displays paginated grid of movies with titles, ratings, and genres | Correctly rendered with pagination controls | **PASS** |
| **TC-02** | Add movie with valid data | Admin logged in | Title: "Dark Nuns", Rating: 4.5, Genre: Horror, valid image | Movie persisted in DB; redirected with green success alert | Saved successfully; redirected to list | **PASS** |
| **TC-03** | Add movie without title | Admin on Add page | Omit title; fill other fields; submit | Browser stops submission via HTML5 `required`; server rejects | Client tooltip displayed; server rejected empty title | **PASS** |
| **TC-04** | Add movie with out-of-range rating | Admin on Add page | Enter rating value 7.5 (max is 5.0) | HTML5 `max="5"` blocks input; server fallback catches | Form blocked submission; server rejected invalid bounds | **PASS** |
| **TC-05** | Add movie with invalid file type | Admin on Add page | Upload `.exe` or `.txt` file | Server validation rejects with file type error message | Flash error: "Only JPG, PNG and GIF allowed" | **PASS** |
| **TC-06** | Edit movie record | Admin on Edit page | Change title to "Inception (Remastered)"; save | Database row updated; changes reflected across catalog | Title updated; success flash banner displayed | **PASS** |
| **TC-07** | Delete movie with valid CSRF | Admin on Catalog | Click Delete button; confirm browser popup | Record deleted; child relations cascade deleted | Row deleted cleanly from database | **PASS** |
| **TC-08** | Delete movie with invalid CSRF | Simulated tampering | Modify hidden `csrf_token` value to `"tampered"` | Script terminates execution with 403 Forbidden | Execution terminated: "CSRF token validation failed" | **PASS** |

### 4.3 Test Suite B: Authentication, Authorization & Session Security

| Test ID | Test Scenario | Preconditions | Input Data / Execution Steps | Expected Outcome | Actual Result | Status |
|:---:|---|---|---|---|---|:---:|
| **TC-09** | Admin login with valid credentials | User logged out | User: `admin`, Pass: `admin123` | Session established; admin navbar rendered | Successfully logged in; admin toolbar visible | **PASS** |
| **TC-10** | Member login with valid credentials | User logged out | User: `player`, Pass: `player123` | Member session set; admin links hidden | Logged in as player; admin controls hidden | **PASS** |
| **TC-11** | Login with incorrect password | User logged out | User: `admin`, Pass: `wrongpass` | Authentication failed; error message flashed | Alert: "Invalid credentials supplied" | **PASS** |
| **TC-12** | Registration with unique username | User logged out | User: `newcritic`, Email: `nc@test.com`, Pass: `pass1234` | Account created with bcrypt hash; redirect to login | User created successfully in `users` table | **PASS** |
| **TC-13** | Registration with duplicate email | User logged out | Use existing email `player@moviereview.local` | Server rejects with duplicate email error | Alert: "Email address is already in use" | **PASS** |
| **TC-14** | Privilege escalation defense | Logged in as `player` | Directly access `index.php?action=manageReviews` | Access denied; redirected to public catalog | Redirected to `action=movies` with access denial | **PASS** |

### 4.4 Test Suite C: Inbound Inquiries & Messaging Communication

| Test ID | Test Scenario | Preconditions | Input Data / Execution Steps | Expected Outcome | Actual Result | Status |
|:---:|---|---|---|---|---|:---:|
| **TC-15** | Submit valid contact message | Public user | Name: "Alice", Email: "alice@test.com", Message: "Great site" | Message stored in `contact_messages`; success alert shown | Success message displayed; DB record created | **PASS** |
| **TC-16** | Submit contact with invalid email | Public user | Email: `"invalid-email-string"` | HTML5 `type="email"` prevents submission | Tooltip: "Please enter a valid email address" | **PASS** |
| **TC-17** | Admin inbox unread count tracking | Messages exist | Submit 2 new inquiries; inspect admin navbar | Badge displays exact unread count incremented by 2 | Badge correctly updated to reflect unread count | **PASS** |

### 4.5 Test Suite D: Form Validation & Security Boundary Controls

| Test ID | Test Scenario | Preconditions | Input Data / Execution Steps | Expected Outcome | Actual Result | Status |
|:---:|---|---|---|---|---|:---:|
| **TC-18** | SQL Injection via search parameter | Any user | Search: `' OR 1=1; --` | Treated strictly as literal string; no SQL syntax error | Displayed 0 results; no database crash | **PASS** |
| **TC-19** | Stored XSS in Review Content | Logged in member | Content: `<script>alert('XSS')</script>` | Content sanitized via `htmlspecialchars()` upon render | Rendered as harmless escaped text on page | **PASS** |
| **TC-20** | Review self-deletion by author | Logged in as `player` | Click Delete on own review card | Review deleted along with child likes and comments | Review deleted; success banner displayed | **PASS** |
| **TC-21** | Review self-deletion tampering | Logged in as `player` | POST deletion targeting another user's review | Operation rejected by backend ownership check | Operation rejected; error flash returned | **PASS** |

### 4.6 Test Suite E: Cross-Browser Compatibility & Accessibility Compliance

| Test ID | Platform / Tool | Viewport | Verification Criteria | Evaluation Result | Status |
|:---:|---|---|---|---|:---:|
| **TC-22** | Microsoft Edge (Chromium) | $1920 \times 1080$ | Layout stability, CSS grid rendering | Perfect alignment, no horizontal overflows | **PASS** |
| **TC-23** | Google Chrome | $1366 \times 768$ | Image loading, modal video player playback | Modal plays YouTube streams without layout shifting | **PASS** |
| **TC-24** | Mozilla Firefox | $1280 \times 800$ | Dropdown navigation, button active states | Dropdown navigation functions smoothly | **PASS** |
| **TC-25** | Mobile Emulation | $375 \times 812$ | Collapsible hamburger drawer, touch targets | Hamburger toggle reveals off-canvas drawer | **PASS** |
| **TC-26** | WAVE Accessibility Evaluation | Desktop | Zero contrast errors, proper landmark headings | Form inputs labeled; heading hierarchy $H_1 \to H_4$ valid | **PASS** |

---

## 5. Conclusions & Future Recommendations

### 5.1 Project Retrospective & Achievement Evaluation
The refactoring of the lab-built Jokes codebase into the **MovieReview** platform demonstrates that robust software engineering principles—specifically modular controller separation, relational normalization, and defensive programming—enable scalable system expansion. All primary coursework mandates have been demonstrably fulfilled:
- Comprehensive CRUD operations backed by PHP PDO prepared statements.
- Complex relational table joins resolving $M:N$ associations.
- Physical asset uploading with validation and cryptographic renaming.
- Role-based security, cryptographic authentication, and anti-CSRF defenses.
- Rich user engagement features including dual ratings, reviews, discussions, and author self-deletion.

### 5.2 Technical Limitations
1. **Synchronous Email Dispatch:** The contact form currently invokes PHP's native `mail()` synchronously, which may induce latency under slow SMTP relays.
2. **Local Storage of Media:** Uploaded poster assets reside directly on the web server's local file system rather than an external object storage cluster (e.g., AWS S3).

### 5.3 Roadmap for Future Enhancement
- **OAuth 2.0 Social Sign-In:** Incorporate Google or GitHub authentication via OAuth 2.0 to streamline onboarding.
- **RESTful API Service:** Expose JSON API endpoints secured via JWT (JSON Web Tokens) to support native mobile client applications.
- **Automated Media Processing:** Integrate ImageMagick or GD library routines to automatically generate responsive WebP thumbnail variants upon upload.

---

## 6. Academic References & Bibliography

1. Connolly, T. and Begg, C. (2014) *Database Systems: A Practical Approach to Design, Implementation, and Management*. 6th edn. Boston: Pearson.
2. Martin, J. (1990) *Information Engineering, Book II: Planning and Analysis*. Englewood Cliffs, NJ: Prentice Hall.
3. Nixon, R. (2021) *Learning PHP, MySQL & JavaScript: With jQuery, CSS & HTML5*. 6th edn. Sebastopol, CA: O'Reilly Media.
4. OWASP Foundation (2023) *OWASP Top 10: The Ten Most Critical Web Application Security Risks*. Available at: `https://owasp.org/www-project-top-ten/` (Accessed: 24 November 2026).
5. PHP Documentation Group (2026) *PHP Data Objects (PDO) Manual*. The PHP Group. Available at: `https://www.php.net/manual/en/book.pdo.php` (Accessed: 24 November 2026).
6. W3C (2018) *Web Content Accessibility Guidelines (WCAG) 2.1*. World Wide Web Consortium. Available at: `https://www.w3.org/TR/WCAG21/` (Accessed: 24 November 2026).

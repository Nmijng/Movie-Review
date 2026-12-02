<?php
class MovieController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    private function csrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    private function setFlash($type, $text) {
        $_SESSION['movie_flash'] = array('type' => $type, 'text' => $text);
    }

    /* Validate 1-5 star form input and convert to the legacy 0-10 movies.rating DB scale. */
    private function validateAndScaleStarRating($rawRating, &$errors) {
        if ($rawRating === '' || !is_numeric($rawRating) || (float) $rawRating < 1 || (float) $rawRating > 5) {
            $errors[] = 'Rating must be a number between 1 and 5.';
            return null;
        }
        return round((float) $rawRating * 2, 1);
    }

    public function listMovies($search = null, $genre = null, $page = null) {
        require_once 'controllers/game_controller.php';
        (new GameController($this->pdo))->synchronizeCatalog();

        $search = $search !== null ? trim((string) $search) : trim((string) ($_GET['q'] ?? ''));
        $genre = $genre !== null ? trim((string) $genre) : trim((string) ($_GET['genre'] ?? ''));
        $page = $page !== null ? max(1, (int) $page) : max(1, (int) ($_GET['page'] ?? 1));

        $genreStmt = $this->pdo->query("SELECT genre_name FROM genres ORDER BY genre_name ASC");
        $availableGenres = $genreStmt ? $genreStmt->fetchAll(PDO::FETCH_COLUMN) : array();

        $where = array();
        $params = array();
        if ($search !== '') {
            $where[] = '(m.title LIKE ? OR m.description LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
        }
        if ($genre !== '') {
            $where[] = 'EXISTS (SELECT 1 FROM movie_genres mg2 JOIN genres g2 ON mg2.genre_id = g2.genre_id WHERE mg2.movie_id = m.movie_id AND g2.genre_name = ?)';
            $params[] = $genre;
        }
        $whereSql = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

        $countStmt = $this->pdo->prepare("SELECT COUNT(DISTINCT m.movie_id) FROM movies m" . $whereSql);
        $countStmt->execute($params);
        $totalMovies = (int) $countStmt->fetchColumn();

        $perPage = 12;
        $totalPages = max(1, (int) ceil($totalMovies / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = $this->pdo->prepare("
            SELECT m.*,
                   GROUP_CONCAT(DISTINCT g.genre_name ORDER BY g.genre_name ASC SEPARATOR ', ') AS genre_name,
                   COALESCE(
                       (SELECT ROUND(AVG(sr.rating) * 2, 1) FROM submitted_reviews sr WHERE sr.movie_id = m.movie_id AND sr.status = 'Accepted'),
                       m.rating
                   ) AS effective_rating
            FROM movies m
            LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
            LEFT JOIN genres g ON mg.genre_id = g.genre_id" .
            $whereSql . "
            GROUP BY m.movie_id
            ORDER BY m.created_at DESC, m.movie_id DESC
            LIMIT " . (int) $perPage . " OFFSET " . (int) $offset
        );
        $stmt->execute($params);
        $movies = $stmt->fetchAll();

        $searchQuery = $search;
        $selectedGenre = $genre;
        $currentPage = $page;
        $csrfToken = $this->csrfToken();
        $flash = $_SESSION['movie_flash'] ?? null;
        unset($_SESSION['movie_flash']);

        include 'templates/header.php';
        include 'templates/movie_list.php';
        include 'templates/footer.php';
    }

    public function addMovie() {
        $errors = array();
        $old = array();
        $old['title'] = '';
        $old['genre_ids'] = array();
        $old['genre_id'] = '';
        $old['description'] = '';
        $old['rating'] = '';
        $old['image_path'] = '';
        $csrfToken = $this->csrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($csrfToken, $_POST['csrf_token'] ?? '')) {
                $errors[] = 'Invalid security token. Please try again.';
            }
            $title = trim($_POST['title'] ?? '');
            $genre_ids = isset($_POST['genre_ids']) && is_array($_POST['genre_ids'])
                ? array_filter(array_map('intval', $_POST['genre_ids']))
                : (isset($_POST['genre_id']) && (int)$_POST['genre_id'] > 0 ? array((int)$_POST['genre_id']) : array());
            $genre_id = !empty($genre_ids) ? reset($genre_ids) : 0;
            $description = trim($_POST['description'] ?? '');
            $rating = trim($_POST['rating'] ?? '');

            $old['title'] = $title;
            $old['genre_ids'] = $genre_ids;
            $old['genre_id'] = $genre_id;
            $old['description'] = $description;
            $old['rating'] = $rating;

            if ($title === '') { $errors[] = 'Movie title is required.'; }
            if (empty($genre_ids)) { $errors[] = 'Please select at least one genre.'; }
            if ($description === '') { $errors[] = 'Description is required.'; }

            if (empty($errors) && isset($_FILES['image'])) {
                if (is_uploaded_file($_FILES['image']['tmp_name'])) {
                    $upload_dir = 'uploads/';
                    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (!in_array($file_extension, array('jpg', 'jpeg', 'png', 'gif'))) {
                        $errors[] = 'Only JPG, PNG and GIF images are allowed.';
                    } else {
                        $image_path = uniqid('movie_') . '.' . $file_extension;
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_path)) {
                            $old['image_path'] = $image_path;
                        } else {
                            $errors[] = 'The image could not be uploaded.';
                        }
                    }
                }
            }

            if (empty($errors)) {
                $imageValue = !empty($old['image_path']) ? $old['image_path'] : null;
                $stmt = $this->pdo->prepare("INSERT INTO movies (title, description, rating, image_path, media_type) VALUES (?, ?, NULL, ?, 'movie')");
                if ($stmt->execute([$title, $description, $imageValue])) {
                    $newMovieId = (int)$this->pdo->lastInsertId();
                    $mgStmt = $this->pdo->prepare("INSERT IGNORE INTO movie_genres (movie_id, genre_id) VALUES (?, ?)");
                    foreach ($genre_ids as $gid) {
                        $mgStmt->execute([$newMovieId, $gid]);
                    }
                    $this->setFlash('success', 'Movie added successfully.');
                    header("Location: index.php?action=list");
                    exit;
                }
            }
        }

        // Fetch genres for the dropdown
        $stmt = $this->pdo->query("SELECT * FROM genres ORDER BY genre_name ASC");
        $genres = $stmt->fetchAll();

        include 'templates/header.php';
        include 'templates/movie_add.php';
        include 'templates/footer.php';
    }

    public function editMovie() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?action=list");
            exit;
        }

        $errors = array();
        $old = array();
        $old['title'] = '';
        $old['genre_ids'] = array();
        $old['genre_id'] = '';
        $old['description'] = '';
        $old['rating'] = '';
        $old['image_path'] = '';
        $csrfToken = $this->csrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($csrfToken, $_POST['csrf_token'] ?? '')) {
                $errors[] = 'Invalid security token. Please try again.';
            }
            $title = trim($_POST['title'] ?? '');
            $genre_ids = isset($_POST['genre_ids']) && is_array($_POST['genre_ids'])
                ? array_filter(array_map('intval', $_POST['genre_ids']))
                : (isset($_POST['genre_id']) && (int)$_POST['genre_id'] > 0 ? array((int)$_POST['genre_id']) : array());
            $genre_id = !empty($genre_ids) ? reset($genre_ids) : 0;
            $description = trim($_POST['description'] ?? '');
            $rating = trim($_POST['rating'] ?? '');
            $image_path = $_POST['existing_image'] ?? '';

            $old['title'] = $title;
            $old['genre_ids'] = $genre_ids;
            $old['genre_id'] = $genre_id;
            $old['description'] = $description;
            $old['rating'] = $rating;
            $old['image_path'] = $image_path;

            if ($title === '') { $errors[] = 'Movie title is required.'; }
            if (empty($genre_ids)) { $errors[] = 'Please select at least one genre.'; }
            if ($description === '') { $errors[] = 'Description is required.'; }

            if (empty($errors) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK && is_uploaded_file($_FILES['image']['tmp_name'])) {
                $upload_dir = 'uploads/';
                $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (!in_array($file_extension, array('jpg', 'jpeg', 'png', 'gif'))) {
                    $errors[] = 'Only JPG, PNG and GIF images are allowed.';
                } else {
                    $image_path = uniqid('movie_') . '.' . $file_extension;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_path)) {
                        $old['image_path'] = $image_path;
                    } else {
                        $errors[] = 'The image could not be uploaded.';
                    }
                }
            }

            if (empty($errors)) {
                $stmt = $this->pdo->prepare("UPDATE movies SET title = ?, description = ?, image_path = ? WHERE movie_id = ?");
                if ($stmt->execute([$title, $description, $image_path, $id])) {
                    $this->pdo->prepare("DELETE FROM movie_genres WHERE movie_id = ?")->execute([$id]);
                    $mgStmt = $this->pdo->prepare("INSERT IGNORE INTO movie_genres (movie_id, genre_id) VALUES (?, ?)");
                    foreach ($genre_ids as $gid) {
                        $mgStmt->execute([$id, $gid]);
                    }
                    $this->setFlash('success', 'Movie updated successfully.');
                    header("Location: index.php?action=list");
                    exit;
                }
            }
        }

        $stmt = $this->pdo->prepare("SELECT * FROM movies WHERE movie_id = ?");
        $stmt->execute([$id]);
        $movie = $stmt->fetch();

        if (!$movie) {
            header("Location: index.php?action=list");
            exit;
        }

        $selectedGenreStmt = $this->pdo->prepare("SELECT genre_id FROM movie_genres WHERE movie_id = ?");
        $selectedGenreStmt->execute([$id]);
        $movie['genre_ids'] = $selectedGenreStmt->fetchAll(PDO::FETCH_COLUMN);
        $movie['genre_id'] = !empty($movie['genre_ids']) ? $movie['genre_ids'][0] : 0;

        $genres = $this->pdo->query("SELECT * FROM genres ORDER BY genre_name ASC")->fetchAll();

        include 'templates/header.php';
        include 'templates/movie_edit.php';
        include 'templates/footer.php';
    }

    public function deleteMovie() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=list");
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $token = $_POST['csrf_token'] ?? '';
        if (!$id || !hash_equals($this->csrfToken(), $token)) {
            $this->setFlash('error', 'The delete request was invalid. Please try again.');
            header("Location: index.php?action=list");
            exit;
        }

        if ($id) {
            // Delete image file first
            $stmt = $this->pdo->prepare("SELECT image_path FROM movies WHERE movie_id = ?");
            $stmt->execute([$id]);
            $movie = $stmt->fetch();
            // Only remove files uploaded through this CRUD screen. Seed poster
            // assets are shared by the public catalogue and must remain intact.
            if ($movie && !empty($movie['image_path']) && str_starts_with($movie['image_path'], 'movie_')) {
                $file = 'uploads/' . $movie['image_path'];
                if (file_exists($file)) { @unlink($file); }
            }

            $stmt = $this->pdo->prepare("DELETE FROM movies WHERE movie_id = ?");
            $stmt->execute([$id]);
            $this->setFlash('success', 'Movie deleted successfully.');
        }
        header("Location: index.php?action=list");
        exit;
    }

    public function ensureContactMessagesSchema() {
        static $migrated = false;
        if ($migrated) { return; }
        $migrated = true;

        $this->pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            message_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NULL DEFAULT NULL,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('pending', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
            status_updated_at TIMESTAMP NULL DEFAULT NULL,
            user_seen TINYINT(1) NOT NULL DEFAULT 1,
            is_read TINYINT(1) NOT NULL DEFAULT 0,
            reply_message TEXT DEFAULT NULL,
            replied_at TIMESTAMP NULL DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");

        $existingCols = array();
        try {
            $colsStmt = $this->pdo->query("SHOW COLUMNS FROM contact_messages");
            if ($colsStmt) {
                foreach ($colsStmt->fetchAll() as $col) {
                    $existingCols[strtolower($col['Field'])] = true;
                }
            }
        } catch (\PDOException $e) {
            return;
        }

        $alterStatements = array(
            'user_id'           => "ALTER TABLE contact_messages ADD COLUMN user_id INT UNSIGNED NULL DEFAULT NULL AFTER message_id",
            'status'            => "ALTER TABLE contact_messages ADD COLUMN status ENUM('pending', 'accepted', 'rejected') NOT NULL DEFAULT 'pending' AFTER message",
            'status_updated_at' => "ALTER TABLE contact_messages ADD COLUMN status_updated_at TIMESTAMP NULL DEFAULT NULL AFTER status",
            'user_seen'         => "ALTER TABLE contact_messages ADD COLUMN user_seen TINYINT(1) NOT NULL DEFAULT 1 AFTER status_updated_at",
            'is_read'           => "ALTER TABLE contact_messages ADD COLUMN is_read TINYINT(1) NOT NULL DEFAULT 0 AFTER user_seen",
            'reply_message'     => "ALTER TABLE contact_messages ADD COLUMN reply_message TEXT DEFAULT NULL AFTER is_read",
            'replied_at'        => "ALTER TABLE contact_messages ADD COLUMN replied_at TIMESTAMP NULL DEFAULT NULL AFTER reply_message",
        );

        foreach ($alterStatements as $colName => $sql) {
            if (empty($existingCols[$colName])) {
                try {
                    $this->pdo->exec($sql);
                } catch (\PDOException $e) {
                    // Ignore if already added concurrently
                }
            }
        }

        // Ensure Foreign Key constraint on user_id -> users(user_id)
        try {
            $fkCheck = $this->pdo->query("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'contact_messages'
                  AND COLUMN_NAME = 'user_id'
                  AND REFERENCED_TABLE_NAME = 'users'
                LIMIT 1
            ");
            if ($fkCheck && !$fkCheck->fetch()) {
                $this->pdo->exec("
                    UPDATE contact_messages cm
                    LEFT JOIN users u ON cm.user_id = u.user_id
                    SET cm.user_id = NULL
                    WHERE cm.user_id IS NOT NULL AND u.user_id IS NULL
                ");
                $this->pdo->exec("
                    ALTER TABLE contact_messages
                    MODIFY COLUMN user_id INT UNSIGNED NULL DEFAULT NULL,
                    ADD CONSTRAINT fk_contact_messages_user
                    FOREIGN KEY (user_id) REFERENCES users(user_id)
                    ON DELETE SET NULL ON UPDATE CASCADE
                ");
            }
        } catch (\PDOException $e) {
            // Non-fatal if users table is not yet created
        }
    }

    public function getUserContactNotifications($userId, $email = '', $limit = 10) {
        $this->ensureContactMessagesSchema();
        $uid = (int) $userId;
        $emailClean = trim((string) $email);
        if ($uid <= 0 && $emailClean === '') {
            return array('items' => array(), 'unread_count' => 0);
        }

        $where = array();
        $params = array();
        if ($uid > 0) {
            $where[] = 'user_id = ?';
            $params[] = $uid;
        }
        if ($emailClean !== '') {
            $where[] = 'LOWER(email) = LOWER(?)';
            $params[] = $emailClean;
        }
        $whereSql = implode(' OR ', $where);
        $limitInt = max(1, min(50, (int) $limit));

        $items = array();
        $unreadCount = 0;
        try {
            $stmt = $this->pdo->prepare("
                SELECT message_id, user_id, name, email, message, status, status_updated_at, user_seen, reply_message, replied_at, created_at
                FROM contact_messages
                WHERE ({$whereSql})
                ORDER BY COALESCE(status_updated_at, replied_at, created_at) DESC, message_id DESC
                LIMIT {$limitInt}
            ");
            $stmt->execute($params);
            $items = $stmt->fetchAll();

            $countStmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM contact_messages
                WHERE ({$whereSql}) AND user_seen = 0
            ");
            $countStmt->execute($params);
            $unreadCount = (int) $countStmt->fetchColumn();
        } catch (\PDOException $e) {
            return array('items' => array(), 'unread_count' => 0);
        }

        return array('items' => $items, 'unread_count' => $unreadCount);
    }

    public function markUserNotificationsRead($userId, $email = '') {
        $this->ensureContactMessagesSchema();
        $uid = (int) $userId;
        $emailClean = trim((string) $email);
        if ($uid <= 0 && $emailClean === '') {
            return false;
        }

        $where = array();
        $params = array();
        if ($uid > 0) {
            $where[] = 'user_id = ?';
            $params[] = $uid;
        }
        if ($emailClean !== '') {
            $where[] = 'LOWER(email) = LOWER(?)';
            $params[] = $emailClean;
        }
        $whereSql = implode(' OR ', $where);

        try {
            $stmt = $this->pdo->prepare("UPDATE contact_messages SET user_seen = 1 WHERE ({$whereSql}) AND user_seen = 0");
            return $stmt->execute($params);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function contact() {
        $this->ensureContactMessagesSchema();
        $message = "";
        $errors = array();
        $loggedUser = !empty($_SESSION['user']) ? $_SESSION['user'] : null;
        $old_name = $loggedUser ? (string) ($loggedUser['username'] ?? '') : '';
        $old_email = $loggedUser ? (string) ($loggedUser['email'] ?? '') : '';
        $old_message = '';

        if (isset($_SESSION['contact_errors']) && is_array($_SESSION['contact_errors'])) {
            $errors = $_SESSION['contact_errors'];
            unset($_SESSION['contact_errors']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $msg = trim($_POST['message'] ?? '');

            $old_name = $name;
            $old_email = $email;
            $old_message = $msg;

            if ($name === '') { $errors[] = 'Please enter your name.'; }
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Please enter a valid email address.'; }
            if ($msg === '') { $errors[] = 'Please enter a message.'; }

            if (empty($errors)) {
                $stored = false;
                $sent = false;
                $submitUserId = ($loggedUser && !empty($loggedUser['user_id'])) ? (int) $loggedUser['user_id'] : null;
                try {
                    $save = $this->pdo->prepare("INSERT INTO contact_messages (user_id, name, email, message, status, user_seen) VALUES (?, ?, ?, ?, 'pending', 1)");
                    $stored = $save->execute([$submitUserId, $name, $email, $msg]);
                } catch (\PDOException $e) {
                    $stored = false;
                }

                // Send real email notification directly to the connected admin email via SMTP
                require_once __DIR__ . '/../services/MailService.php';
                $mailService = new MailService();
                if ($mailService->isConfigured()) {
                    $sent = $mailService->sendContactNotification($name, $email, $msg);
                    if (!$sent && $mailService->getLastError() !== '') {
                        error_log('[MovieReview MailService] Contact email failed: ' . $mailService->getLastError());
                    }
                }

                if ($stored || $sent) {
                    $old_name = $loggedUser ? (string) ($loggedUser['username'] ?? '') : '';
                    $old_email = $loggedUser ? (string) ($loggedUser['email'] ?? '') : '';
                    $old_message = '';
                    $bellHint = $loggedUser ? ' You can track its status (Pending / Accepted / Rejected) from the notification bell in the header.' : '';
                    if ($sent) {
                        $message = "Thank you, " . htmlspecialchars($name) . ". Your request has been submitted (Status: Pending) and forwarded to the admin." . $bellHint;
                    } else {
                        $message = "Thank you, " . htmlspecialchars($name) . ". Your request has been received (Status: Pending)." . $bellHint;
                    }
                } else {
                    $errors[] = 'The message could not be sent right now. Please try again later.';
                }
            }
        }

        include 'templates/header.php';
        include 'templates/contact.php';
        include 'templates/footer.php';
    }

    public function listMessages() {
        require_once __DIR__ . '/../services/MailService.php';
        $this->ensureContactMessagesSchema();

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!hash_equals($this->csrfToken(), $token)) {
                $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Invalid security token.');
                header('Location: index.php?action=messages');
                exit;
            }

            // Handle Save Admin Email / SMTP Settings
            if (isset($_POST['save_mail_settings'])) {
                $existingCfg = getMailConfig();
                $adminEmail = trim((string) ($_POST['admin_email'] ?? ''));
                $smtpUsername = trim((string) ($_POST['smtp_username'] ?? ''));
                $smtpPasswordInput = trim((string) ($_POST['smtp_password'] ?? ''));
                $smtpHost = trim((string) ($_POST['smtp_host'] ?? 'smtp.gmail.com')) ?: 'smtp.gmail.com';
                $smtpPort = (int) ($_POST['smtp_port'] ?? 587) ?: 587;
                $smtpEncryption = trim((string) ($_POST['smtp_encryption'] ?? 'tls'));
                $fromName = trim((string) ($_POST['from_name'] ?? 'MovieReview')) ?: 'MovieReview';
                $enabled = isset($_POST['mail_enabled']) ? true : false;

                if ($smtpUsername === '' && $adminEmail !== '') {
                    $smtpUsername = $adminEmail;
                }
                if ($adminEmail === '' && $smtpUsername !== '') {
                    $adminEmail = $smtpUsername;
                }

                $finalPassword = $smtpPasswordInput !== '' ? $smtpPasswordInput : (string) ($existingCfg['smtp_password'] ?? '');

                if ($adminEmail === '' || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                    $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Please enter a valid Admin Email address.');
                } elseif ($smtpUsername === '' || !filter_var($smtpUsername, FILTER_VALIDATE_EMAIL)) {
                    $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Please enter a valid SMTP Sender Email address.');
                } elseif ($enabled && $finalPassword === '') {
                    $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Please enter your 16-character Google App Password to enable real email delivery.');
                } else {
                    $saved = saveMailConfig([
                        'enabled'         => $enabled,
                        'smtp_host'       => $smtpHost,
                        'smtp_port'       => $smtpPort,
                        'smtp_encryption' => $smtpEncryption,
                        'smtp_username'   => $smtpUsername,
                        'smtp_password'   => $finalPassword,
                        'from_name'       => $fromName,
                        'admin_email'     => $adminEmail,
                    ]);

                    if ($saved) {
                        if (!empty($_SESSION['user']['user_id'])) {
                            try {
                                $adminUid = (int) $_SESSION['user']['user_id'];
                                $dupCheck = $this->pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ? LIMIT 1");
                                $dupCheck->execute([$adminEmail, $adminUid]);
                                if (!$dupCheck->fetch()) {
                                    $updUser = $this->pdo->prepare("UPDATE users SET email = ? WHERE user_id = ?");
                                    $updUser->execute([$adminEmail, $adminUid]);
                                    $_SESSION['user']['email'] = $adminEmail;
                                }
                            } catch (\PDOException $e) {
                                // Non-fatal if users table constraint prevents update
                            }
                        }
                        $_SESSION['messages_flash'] = array('type' => 'success', 'text' => 'Admin email settings saved! Connected to ' . $adminEmail . '. Click "Send Test Email" to verify.');
                    } else {
                        $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Could not save config/mail.local.php. Please check folder write permissions.');
                    }
                }
                header('Location: index.php?action=messages');
                exit;
            }

            // Handle Send Test Email
            if (isset($_POST['send_test_email'])) {
                $mailService = new MailService();
                if ($mailService->sendTestEmail()) {
                    $cfg = getMailConfig();
                    $_SESSION['messages_flash'] = array('type' => 'success', 'text' => 'Test email sent successfully to ' . $cfg['admin_email'] . '! Check your inbox (and Spam folder).');
                } else {
                    $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Failed to send test email: ' . $mailService->getLastError());
                }
                header('Location: index.php?action=messages');
                exit;
            }

            // Handle Accept / Reject / Pending Status Decision
            if (isset($_POST['update_status_id'])) {
                $statusId = filter_input(INPUT_POST, 'update_status_id', FILTER_VALIDATE_INT);
                $newStatus = strtolower(trim((string) ($_POST['request_status'] ?? '')));
                if ($statusId && in_array($newStatus, array('pending', 'accepted', 'rejected'), true)) {
                    $userSeenVal = ($newStatus === 'pending') ? 1 : 0;
                    $stmt = $this->pdo->prepare("UPDATE contact_messages SET status = ?, status_updated_at = NOW(), is_read = 1, user_seen = ? WHERE message_id = ?");
                    $stmt->execute(array($newStatus, $userSeenVal, $statusId));

                    $emailSent = false;
                    if (in_array($newStatus, array('accepted', 'rejected'), true)) {
                        $msgInfo = $this->pdo->prepare("SELECT name, email, message, reply_message FROM contact_messages WHERE message_id = ? LIMIT 1");
                        $msgInfo->execute(array($statusId));
                        $recipient = $msgInfo->fetch();
                        if ($recipient && !empty($recipient['email'])) {
                            $mailService = new MailService();
                            if ($mailService->isConfigured()) {
                                $emailSent = $mailService->sendRequestStatusUpdate(
                                    $recipient['email'],
                                    $recipient['name'],
                                    $newStatus,
                                    $recipient['message'],
                                    (string) ($recipient['reply_message'] ?? '')
                                );
                            }
                        }
                    }

                    $label = ucfirst($newStatus);
                    $extra = ($newStatus === 'pending')
                        ? 'Request status reset to Pending.'
                        : ('Request marked as ' . $label . ' — user has been notified' . ($emailSent ? ' via bell & email.' : ' via notification bell.'));
                    $_SESSION['messages_flash'] = array('type' => 'success', 'text' => $extra);
                } else {
                    $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Invalid status update request.');
                }
                header('Location: index.php?action=messages');
                exit;
            }

            // Handle Delete
            if (isset($_POST['delete_message_id'])) {
                $delId = filter_input(INPUT_POST, 'delete_message_id', FILTER_VALIDATE_INT);
                if ($delId) {
                    $delStmt = $this->pdo->prepare("DELETE FROM contact_messages WHERE message_id = ?");
                    $delStmt->execute(array($delId));
                    $_SESSION['messages_flash'] = array('type' => 'success', 'text' => 'Message removed successfully.');
                } else {
                    $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Invalid delete request.');
                }
                header('Location: index.php?action=messages');
                exit;
            }

            // Handle Toggle Read / Unread
            if (isset($_POST['toggle_read_id'])) {
                $toggleId = filter_input(INPUT_POST, 'toggle_read_id', FILTER_VALIDATE_INT);
                if ($toggleId) {
                    $stmt = $this->pdo->prepare("UPDATE contact_messages SET is_read = IF(is_read = 1, 0, 1) WHERE message_id = ?");
                    $stmt->execute(array($toggleId));
                    $_SESSION['messages_flash'] = array('type' => 'success', 'text' => 'Message read status updated.');
                }
                header('Location: index.php?action=messages');
                exit;
            }

            // Handle Mark All as Read
            if (isset($_POST['mark_all_read'])) {
                $this->pdo->exec("UPDATE contact_messages SET is_read = 1 WHERE is_read = 0");
                $_SESSION['messages_flash'] = array('type' => 'success', 'text' => 'All messages have been marked as read.');
                header('Location: index.php?action=messages');
                exit;
            }

            // Handle Admin Reply (with optional Accept / Reject decision)
            if (isset($_POST['reply_message_id'])) {
                $replyId = filter_input(INPUT_POST, 'reply_message_id', FILTER_VALIDATE_INT);
                $replyText = trim((string)($_POST['reply_content'] ?? ''));
                $replyStatus = strtolower(trim((string)($_POST['reply_status'] ?? 'keep')));
                if ($replyId && $replyText !== '') {
                    if (in_array($replyStatus, array('pending', 'accepted', 'rejected'), true)) {
                        $stmt = $this->pdo->prepare("UPDATE contact_messages SET reply_message = ?, replied_at = NOW(), status = ?, status_updated_at = NOW(), is_read = 1, user_seen = 0 WHERE message_id = ?");
                        $stmt->execute(array($replyText, $replyStatus, $replyId));
                    } else {
                        $stmt = $this->pdo->prepare("UPDATE contact_messages SET reply_message = ?, replied_at = NOW(), is_read = 1, user_seen = 0 WHERE message_id = ?");
                        $stmt->execute(array($replyText, $replyId));
                    }

                    // Send real email reply via SMTP if configured
                    $emailSent = false;
                    $emailErr = '';
                    $msgInfo = $this->pdo->prepare("SELECT name, email, message, status FROM contact_messages WHERE message_id = ? LIMIT 1");
                    $msgInfo->execute(array($replyId));
                    $recipient = $msgInfo->fetch();
                    if ($recipient && !empty($recipient['email'])) {
                        $mailService = new MailService();
                        if ($mailService->isConfigured()) {
                            if (in_array($replyStatus, array('accepted', 'rejected'), true)) {
                                $emailSent = $mailService->sendRequestStatusUpdate(
                                    $recipient['email'],
                                    $recipient['name'],
                                    $replyStatus,
                                    $recipient['message'],
                                    $replyText
                                );
                            } else {
                                $emailSent = $mailService->sendAdminReply(
                                    $recipient['email'],
                                    $recipient['name'],
                                    $replyText,
                                    $recipient['message']
                                );
                            }
                            if (!$emailSent) {
                                $emailErr = $mailService->getLastError();
                            }
                        }
                    }

                    $statusSuffix = in_array($replyStatus, array('accepted', 'rejected'), true) ? (' & marked as ' . ucfirst($replyStatus)) : '';
                    if ($emailSent) {
                        $_SESSION['messages_flash'] = array('type' => 'success', 'text' => 'Response saved' . $statusSuffix . ', user notified via bell & emailed to ' . $recipient['email'] . '.');
                    } elseif ($emailErr !== '') {
                        $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Response saved' . $statusSuffix . ' & user notified via bell, but email delivery failed: ' . $emailErr);
                    } else {
                        $_SESSION['messages_flash'] = array('type' => 'success', 'text' => 'Response saved' . $statusSuffix . ' and user notified via notification bell.');
                    }
                } else {
                    $_SESSION['messages_flash'] = array('type' => 'error', 'text' => 'Reply content cannot be empty.');
                }
                header('Location: index.php?action=messages');
                exit;
            }
        }

        $stmt = $this->pdo->query("SELECT message_id, user_id, name, email, message, status, status_updated_at, user_seen, is_read, reply_message, replied_at, created_at FROM contact_messages ORDER BY is_read ASC, created_at DESC, message_id DESC");
        $messages = $stmt ? $stmt->fetchAll() : array();
        $mailConfig = getMailConfig();
        $mailConfigured = isMailConfigured($mailConfig);
        $csrfToken = $this->csrfToken();
        $flash = $_SESSION['messages_flash'] ?? null;
        unset($_SESSION['messages_flash']);

        include 'templates/header.php';
        include 'templates/admin_messages.php';
        include 'templates/footer.php';
    }
}
?>

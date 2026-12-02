<?php
class CookieController {
    private $pdo;
    private const COOKIE_NAME = 'mr_cookie_consent';
    private const VERSION = '1.0';
    private const TTL_SECONDS = 15552000; // 180 days

    public function __construct($pdo = null) {
        $this->pdo = $pdo;
    }

    private function ensureTable(): void {
        if (!$this->pdo) { return; }
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS cookie_consents (
                consent_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                user_id INT UNSIGNED NULL,
                visitor_token VARCHAR(64) NOT NULL UNIQUE,
                essential TINYINT(1) NOT NULL DEFAULT 1,
                preferences TINYINT(1) NOT NULL DEFAULT 0,
                analytics TINYINT(1) NOT NULL DEFAULT 0,
                consent_version VARCHAR(16) NOT NULL DEFAULT '1.0',
                ip_hash CHAR(64) NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_cookie_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (\PDOException $e) {
            // Fallback without FK if users table engine/type differs
            try {
                $this->pdo->exec("CREATE TABLE IF NOT EXISTS cookie_consents (
                    consent_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    user_id INT UNSIGNED NULL,
                    visitor_token VARCHAR(64) NOT NULL UNIQUE,
                    essential TINYINT(1) NOT NULL DEFAULT 1,
                    preferences TINYINT(1) NOT NULL DEFAULT 0,
                    analytics TINYINT(1) NOT NULL DEFAULT 0,
                    consent_version VARCHAR(16) NOT NULL DEFAULT '1.0',
                    ip_hash CHAR(64) NULL,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            } catch (\PDOException $ignored) {}
        }
    }

    private function setAppCookie(string $name, string $value, int $expires): void {
        setcookie($name, $value, [
            'expires'  => $expires,
            'path'     => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
        if ($expires < time()) {
            unset($_COOKIE[$name]);
        } else {
            $_COOKIE[$name] = $value;
        }
    }

    public function getConsent(?int $userId = null): ?array {
        if (!empty($_COOKIE[self::COOKIE_NAME])) {
            $decoded = json_decode((string) $_COOKIE[self::COOKIE_NAME], true);
            if (is_array($decoded) && isset($decoded['essential'])) {
                return [
                    'essential'   => true,
                    'preferences' => !empty($decoded['preferences']),
                    'analytics'   => !empty($decoded['analytics']),
                    'version'     => (string) ($decoded['version'] ?? self::VERSION),
                    'token'       => (string) ($decoded['token'] ?? ''),
                ];
            }
        }

        if ($this->pdo && $userId && $userId > 0) {
            try {
                $this->ensureTable();
                $stmt = $this->pdo->prepare("SELECT visitor_token, preferences, analytics, consent_version FROM cookie_consents WHERE user_id = ? ORDER BY updated_at DESC LIMIT 1");
                $stmt->execute([$userId]);
                $row = $stmt->fetch();
                if ($row) {
                    return [
                        'essential'   => true,
                        'preferences' => !empty($row['preferences']),
                        'analytics'   => !empty($row['analytics']),
                        'version'     => (string) ($row['consent_version'] ?? self::VERSION),
                        'token'       => (string) ($row['visitor_token'] ?? ''),
                    ];
                }
            } catch (\PDOException $e) {}
        }

        return null;
    }

    public function saveConsent(bool $preferences, bool $analytics, ?int $userId = null): array {
        $existing = $this->getConsent($userId);
        $token = (!empty($existing['token']) && preg_match('/^[a-f0-9]{16,64}$/', $existing['token']))
            ? $existing['token']
            : bin2hex(random_bytes(16));

        $payload = [
            'essential'   => true,
            'preferences' => $preferences,
            'analytics'   => $analytics,
            'version'     => self::VERSION,
            'token'       => $token,
            'updated_at'  => date('c'),
        ];

        $this->setAppCookie(self::COOKIE_NAME, json_encode($payload), time() + self::TTL_SECONDS);

        if (!$preferences) {
            $this->setAppCookie('mr_pref_view', '', time() - 3600);
            $this->setAppCookie('mr_pref_sort', '', time() - 3600);
        }
        if (!$analytics) {
            $this->setAppCookie('mr_recent_movies', '', time() - 3600);
        }

        if ($this->pdo) {
            try {
                $this->ensureTable();
                $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
                $ipHash = $ip !== '' ? hash('sha256', $ip . '|moviereview-cookie') : null;
                $uid = ($userId && $userId > 0) ? $userId : null;

                $stmt = $this->pdo->prepare("INSERT INTO cookie_consents (user_id, visitor_token, essential, preferences, analytics, consent_version, ip_hash)
                    VALUES (?, ?, 1, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        user_id = COALESCE(VALUES(user_id), user_id),
                        preferences = VALUES(preferences),
                        analytics = VALUES(analytics),
                        consent_version = VALUES(consent_version),
                        ip_hash = VALUES(ip_hash),
                        updated_at = CURRENT_TIMESTAMP");
                $stmt->execute([
                    $uid,
                    $token,
                    $preferences ? 1 : 0,
                    $analytics ? 1 : 0,
                    self::VERSION,
                    $ipHash,
                ]);
            } catch (\PDOException $e) {
                error_log('[MovieReview CookieController] DB save failed: ' . $e->getMessage());
            }
        }

        return $payload;
    }

    public function rememberMoviePreferences(?string $view, ?string $sort, ?int $userId = null): void {
        $consent = $this->getConsent($userId);
        if (!$consent || empty($consent['preferences'])) { return; }
        $exp = time() + self::TTL_SECONDS;
        if ($view !== null && in_array($view, ['list', 'grid'], true)) {
            $this->setAppCookie('mr_pref_view', $view, $exp);
        }
        if ($sort !== null && in_array($sort, ['rating', 'recent', 'mostReviewed', 'title'], true)) {
            $this->setAppCookie('mr_pref_sort', $sort, $exp);
        }
    }

    public function recordRecentMovie(int $movieId, ?int $userId = null): void {
        if ($movieId <= 0) { return; }
        $consent = $this->getConsent($userId);
        if (!$consent || empty($consent['analytics'])) { return; }
        $list = [];
        if (!empty($_COOKIE['mr_recent_movies'])) {
            $raw = json_decode((string) $_COOKIE['mr_recent_movies'], true);
            if (is_array($raw)) {
                $list = array_values(array_filter(array_map('intval', $raw), fn($v) => $v > 0 && $v !== $movieId));
            }
        }
        array_unshift($list, $movieId);
        $list = array_slice($list, 0, 5);
        $this->setAppCookie('mr_recent_movies', json_encode($list), time() + self::TTL_SECONDS);
    }
}

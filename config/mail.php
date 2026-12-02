<?php
/**
 * Mail configuration helper for MovieReview.
 *
 * Defaults are defined here; real credentials entered in the Admin panel
 * (or edited manually) are stored in config/mail.local.php.
 */

if (!function_exists('getMailConfig')) {
    function getMailConfigPath(): string {
        return __DIR__ . '/mail.local.php';
    }

    function getDefaultMailConfig(): array {
        return [
            'enabled'         => false,
            'smtp_host'       => 'smtp.gmail.com',
            'smtp_port'       => 587,
            'smtp_encryption' => 'tls', // 'tls' (port 587) or 'ssl' (port 465)
            'smtp_username'   => '',    // Your Gmail address, e.g. yourname@gmail.com
            'smtp_password'   => '',    // Your 16-character Google App Password
            'from_name'       => 'MovieReview',
            'admin_email'     => '',    // Real admin email that receives contact messages
        ];
    }

    function getMailConfig(): array {
        $config = getDefaultMailConfig();
        $localPath = getMailConfigPath();
        if (is_file($localPath)) {
            $local = include $localPath;
            if (is_array($local)) {
                $config = array_merge($config, $local);
            }
        }
        return $config;
    }

    function isMailConfigured(?array $config = null): bool {
        $cfg = $config ?? getMailConfig();
        return !empty($cfg['enabled'])
            && !empty($cfg['smtp_host'])
            && !empty($cfg['smtp_port'])
            && !empty($cfg['smtp_username'])
            && !empty($cfg['smtp_password'])
            && !empty($cfg['admin_email'])
            && filter_var($cfg['admin_email'], FILTER_VALIDATE_EMAIL) !== false;
    }

    function saveMailConfig(array $newConfig): bool {
        $merged = array_merge(getDefaultMailConfig(), getMailConfig(), $newConfig);
        $merged['enabled'] = !empty($merged['enabled']);
        $merged['smtp_host'] = trim((string) $merged['smtp_host']);
        $merged['smtp_port'] = (int) $merged['smtp_port'] ?: 587;
        $enc = strtolower(trim((string) $merged['smtp_encryption']));
        $merged['smtp_encryption'] = in_array($enc, ['tls', 'ssl', 'none'], true) ? $enc : 'tls';
        $merged['smtp_username'] = trim((string) $merged['smtp_username']);
        // Strip spaces from Google App Passwords (e.g. "abcd efgh ijkl mnop")
        $merged['smtp_password'] = preg_replace('/\s+/', '', trim((string) $merged['smtp_password']));
        $merged['from_name'] = trim((string) $merged['from_name']) ?: 'MovieReview';
        $merged['admin_email'] = trim((string) $merged['admin_email']);

        $export = "<?php\n// Auto-generated local SMTP configuration (do not commit real passwords to public repos).\nreturn " . var_export($merged, true) . ";\n";
        return file_put_contents(getMailConfigPath(), $export, LOCK_EX) !== false;
    }
}

<?php
require_once __DIR__ . '/../config/mail.php';

/**
 * Lightweight, zero-dependency SMTP Mailer for PHP 8+ (XAMPP compatible).
 * Supports Gmail SMTP (STARTTLS on port 587 and SSL on port 465), UTF-8 subjects/bodies,
 * HTML + plain-text multipart messages, and Reply-To headers.
 */
class MailService {
    private array $config;
    private string $lastError = '';

    public function __construct(?array $config = null) {
        $this->config = $config ?? getMailConfig();
    }

    public function getLastError(): string {
        return $this->lastError;
    }

    public function isConfigured(): bool {
        return isMailConfigured($this->config);
    }

    /**
     * Send a contact form notification directly to the connected admin email.
     */
    public function sendContactNotification(string $senderName, string $senderEmail, string $messageBody): bool {
        if (!$this->isConfigured()) {
            $this->lastError = 'SMTP mail is not configured yet.';
            return false;
        }

        $adminEmail = $this->config['admin_email'];
        $subject = '[MovieReview Contact] New message from ' . $senderName;

        $safeName = htmlspecialchars($senderName, ENT_QUOTES, 'UTF-8');
        $safeEmail = htmlspecialchars($senderEmail, ENT_QUOTES, 'UTF-8');
        $safeMsgHtml = nl2br(htmlspecialchars($messageBody, ENT_QUOTES, 'UTF-8'));
        $sentTime = date('Y-m-d H:i:s');

        $htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:24px;background:#0b1320;font-family:Segoe UI,Arial,sans-serif;color:#e2e8f0;">
  <div style="max-width:600px;margin:0 auto;background:#111c2d;border:1px solid #1e2d3d;border-radius:10px;overflow:hidden;">
    <div style="background:#e11d48;padding:18px 24px;">
      <h2 style="margin:0;color:#ffffff;font-size:20px;">MovieReview — New Contact Message</h2>
    </div>
    <div style="padding:24px;">
      <p style="margin:0 0 16px;color:#94a3b8;font-size:14px;">A user has submitted a new request through the <strong>Contact Us</strong> form:</p>
      <table style="width:100%;border-collapse:collapse;margin-bottom:20px;font-size:14px;">
        <tr>
          <td style="padding:8px 0;color:#94a3b8;width:110px;"><strong>Full Name:</strong></td>
          <td style="padding:8px 0;color:#f8fafc;">{$safeName}</td>
        </tr>
        <tr>
          <td style="padding:8px 0;color:#94a3b8;"><strong>Email:</strong></td>
          <td style="padding:8px 0;"><a href="mailto:{$safeEmail}" style="color:#fb7185;text-decoration:none;">{$safeEmail}</a></td>
        </tr>
        <tr>
          <td style="padding:8px 0;color:#94a3b8;"><strong>Time:</strong></td>
          <td style="padding:8px 0;color:#cbd5e1;">{$sentTime}</td>
        </tr>
      </table>
      <div style="background:#0a1220;border-left:3px solid #e11d48;border-radius:0 6px 6px 0;padding:16px;color:#f1f5f9;line-height:1.6;font-size:14px;">
        {$safeMsgHtml}
      </div>
      <p style="margin:20px 0 0;color:#64748b;font-size:12px;">
        Tip: You can click <strong>Reply</strong> in your email client to respond directly to {$safeName} ({$safeEmail}), or reply from the MovieReview Admin Messages dashboard.
      </p>
    </div>
  </div>
</body>
</html>
HTML;

        $plainBody = "MovieReview - New Contact Message\n"
            . "===================================\n"
            . "Full Name: {$senderName}\n"
            . "Email: {$senderEmail}\n"
            . "Time: {$sentTime}\n\n"
            . "Message:\n{$messageBody}\n";

        return $this->send($adminEmail, $subject, $htmlBody, $plainBody, $senderEmail, $senderName);
    }

    /**
     * Send an admin reply email back to the user who submitted the contact form.
     */
    public function sendAdminReply(string $recipientEmail, string $recipientName, string $replyText, string $originalMessage): bool {
        if (!$this->isConfigured()) {
            $this->lastError = 'SMTP mail is not configured yet.';
            return false;
        }

        $subject = 'Re: Your message to MovieReview';
        $safeName = htmlspecialchars($recipientName, ENT_QUOTES, 'UTF-8');
        $safeReply = nl2br(htmlspecialchars($replyText, ENT_QUOTES, 'UTF-8'));
        $safeOriginal = nl2br(htmlspecialchars($originalMessage, ENT_QUOTES, 'UTF-8'));

        $htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:24px;background:#0b1320;font-family:Segoe UI,Arial,sans-serif;color:#e2e8f0;">
  <div style="max-width:600px;margin:0 auto;background:#111c2d;border:1px solid #1e2d3d;border-radius:10px;overflow:hidden;">
    <div style="background:#e11d48;padding:18px 24px;">
      <h2 style="margin:0;color:#ffffff;font-size:20px;">MovieReview — Admin Response</h2>
    </div>
    <div style="padding:24px;">
      <p style="margin:0 0 14px;color:#f8fafc;font-size:15px;">Hi {$safeName},</p>
      <div style="background:#0a1220;border-left:3px solid #38bdf8;border-radius:0 6px 6px 0;padding:16px;color:#f1f5f9;line-height:1.6;font-size:14px;margin-bottom:18px;">
        {$safeReply}
      </div>
      <p style="margin:0 0 8px;color:#94a3b8;font-size:12px;text-transform:uppercase;letter-spacing:0.05em;">Your original message:</p>
      <div style="background:#09111d;border:1px solid #1e2d3d;border-radius:6px;padding:12px;color:#94a3b8;font-size:13px;line-height:1.5;">
        {$safeOriginal}
      </div>
    </div>
  </div>
</body>
</html>
HTML;

        $plainBody = "Hi {$recipientName},\n\n{$replyText}\n\n---\nYour original message:\n{$originalMessage}\n";
        $adminEmail = $this->config['admin_email'];

        return $this->send($recipientEmail, $subject, $htmlBody, $plainBody, $adminEmail, $this->config['from_name'] ?? 'MovieReview');
    }

    /**
     * Send a request status decision (Accepted / Rejected) email back to the user.
     */
    public function sendRequestStatusUpdate(string $recipientEmail, string $recipientName, string $status, string $originalMessage, string $adminNote = ''): bool {
        if (!$this->isConfigured()) {
            $this->lastError = 'SMTP mail is not configured yet.';
            return false;
        }

        $isAccepted = ($status === 'accepted');
        $statusLabel = $isAccepted ? 'Accepted' : 'Rejected';
        $badgeColor = $isAccepted ? '#10b981' : '#f43f5e';
        $subject = '[MovieReview] Your request has been ' . $statusLabel;

        $safeName = htmlspecialchars($recipientName, ENT_QUOTES, 'UTF-8');
        $safeOriginal = nl2br(htmlspecialchars($originalMessage, ENT_QUOTES, 'UTF-8'));
        $noteHtml = '';
        $notePlain = '';
        if (trim($adminNote) !== '') {
            $safeNote = nl2br(htmlspecialchars($adminNote, ENT_QUOTES, 'UTF-8'));
            $noteHtml = '<p style="margin:16px 0 6px;color:#94a3b8;font-size:12px;text-transform:uppercase;letter-spacing:0.05em;">Admin Note:</p>'
                . '<div style="background:#0a1220;border-left:3px solid #38bdf8;border-radius:0 6px 6px 0;padding:14px;color:#f1f5f9;line-height:1.6;font-size:14px;">' . $safeNote . '</div>';
            $notePlain = "\nAdmin Note:\n{$adminNote}\n";
        }

        $summaryLine = $isAccepted
            ? 'Great news! Our admin team has reviewed and accepted your request.'
            : 'Our admin team has reviewed your request and could not approve it at this time.';

        $htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:24px;background:#0b1320;font-family:Segoe UI,Arial,sans-serif;color:#e2e8f0;">
  <div style="max-width:600px;margin:0 auto;background:#111c2d;border:1px solid #1e2d3d;border-radius:10px;overflow:hidden;">
    <div style="background:{$badgeColor};padding:18px 24px;">
      <h2 style="margin:0;color:#ffffff;font-size:20px;">MovieReview — Request {$statusLabel}</h2>
    </div>
    <div style="padding:24px;">
      <p style="margin:0 0 12px;color:#f8fafc;font-size:15px;">Hi {$safeName},</p>
      <p style="margin:0 0 16px;color:#cbd5e1;font-size:14px;line-height:1.6;">{$summaryLine}</p>
      <p style="margin:0 0 8px;color:#94a3b8;font-size:12px;text-transform:uppercase;letter-spacing:0.05em;">Your request:</p>
      <div style="background:#09111d;border:1px solid #1e2d3d;border-radius:6px;padding:12px;color:#94a3b8;font-size:13px;line-height:1.5;">
        {$safeOriginal}
      </div>
      {$noteHtml}
    </div>
  </div>
</body>
</html>
HTML;

        $plainBody = "Hi {$recipientName},\n\nStatus: {$statusLabel}\n{$summaryLine}\n\nYour request:\n{$originalMessage}\n{$notePlain}";
        $adminEmail = $this->config['admin_email'];

        return $this->send($recipientEmail, $subject, $htmlBody, $plainBody, $adminEmail, $this->config['from_name'] ?? 'MovieReview');
    }

    /**
     * Send a test email to the connected admin email to verify SMTP settings.
     */
    public function sendTestEmail(): bool {
        if (!$this->isConfigured()) {
            $this->lastError = 'Please fill in Gmail address, App Password, and Admin Email first.';
            return false;
        }
        $adminEmail = $this->config['admin_email'];
        $subject = '[MovieReview] Admin Email Connected Successfully';
        $time = date('Y-m-d H:i:s');
        $html = "<div style=\"font-family:Segoe UI,Arial,sans-serif;padding:20px;background:#0b1320;color:#f8fafc;border-radius:8px;\">"
            . "<h2 style=\"color:#fb7185;margin-top:0;\">MovieReview Email Connected!</h2>"
            . "<p>Your real admin email (<strong>" . htmlspecialchars($adminEmail, ENT_QUOTES, 'UTF-8') . "</strong>) is now linked to MovieReview.</p>"
            . "<p>All future Contact Us submissions will be delivered directly to this inbox.</p>"
            . "<p style=\"color:#94a3b8;font-size:12px;\">Verified at: {$time}</p>"
            . "</div>";
        $plain = "MovieReview Email Connected!\nYour real admin email ({$adminEmail}) is now linked.\nVerified at: {$time}\n";

        return $this->send($adminEmail, $subject, $html, $plain);
    }

    /**
     * Core SMTP delivery method.
     */
    public function send(
        string $toEmail,
        string $subject,
        string $htmlBody,
        string $plainBody = '',
        ?string $replyToEmail = null,
        ?string $replyToName = null
    ): bool {
        $this->lastError = '';

        $host = trim((string) ($this->config['smtp_host'] ?? ''));
        $port = (int) ($this->config['smtp_port'] ?? 587);
        $encryption = strtolower(trim((string) ($this->config['smtp_encryption'] ?? 'tls')));
        $username = trim((string) ($this->config['smtp_username'] ?? ''));
        $password = (string) ($this->config['smtp_password'] ?? '');
        $fromName = trim((string) ($this->config['from_name'] ?? 'MovieReview'));
        $fromEmail = $username;

        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            $this->lastError = 'Invalid recipient email address.';
            return false;
        }
        if ($host === '' || $port <= 0 || $username === '' || $password === '') {
            $this->lastError = 'Incomplete SMTP configuration.';
            return false;
        }

        $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $context = stream_context_create([
            'ssl' => [
                'verify_peer'       => true,
                'verify_peer_name'  => true,
                'allow_self_signed' => false,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
        if (!$socket) {
            $this->lastError = "SMTP connection failed ({$errno}): {$errstr}";
            return false;
        }
        stream_set_timeout($socket, 15);

        try {
            $this->expectCode($socket, [220]);
            $ehloHost = preg_replace('/[^a-zA-Z0-9.-]/', '', $_SERVER['SERVER_NAME'] ?? 'localhost') ?: 'localhost';
            $this->sendCommand($socket, "EHLO {$ehloHost}", [250]);

            if ($encryption === 'tls') {
                $this->sendCommand($socket, 'STARTTLS', [220]);
                $cryptoOk = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                if (!$cryptoOk) {
                    throw new \RuntimeException('Failed to enable STARTTLS encryption.');
                }
                $this->sendCommand($socket, "EHLO {$ehloHost}", [250]);
            }

            $this->sendCommand($socket, 'AUTH LOGIN', [334]);
            $this->sendCommand($socket, base64_encode($username), [334]);
            $this->sendCommand($socket, base64_encode($password), [235]);

            $this->sendCommand($socket, "MAIL FROM:<{$fromEmail}>", [250]);
            $this->sendCommand($socket, "RCPT TO:<{$toEmail}>", [250, 251]);
            $this->sendCommand($socket, 'DATA', [354]);

            $rawMessage = $this->buildMimeMessage(
                $fromEmail,
                $fromName,
                $toEmail,
                $subject,
                $htmlBody,
                $plainBody !== '' ? $plainBody : strip_tags($htmlBody),
                $replyToEmail,
                $replyToName
            );

            // Dot-stuffing per RFC 5321
            $stuffed = preg_replace('/^\./m', '..', str_replace(["\r\n", "\r"], "\n", $rawMessage));
            $stuffed = str_replace("\n", "\r\n", $stuffed);

            fwrite($socket, $stuffed . "\r\n.\r\n");
            $this->expectCode($socket, [250]);

            $this->sendCommand($socket, 'QUIT', [221]);
            fclose($socket);
            return true;
        } catch (\Throwable $e) {
            $this->lastError = $e->getMessage();
            @fclose($socket);
            return false;
        }
    }

    private function sendCommand($socket, string $command, array $expectedCodes): string {
        fwrite($socket, $command . "\r\n");
        return $this->expectCode($socket, $expectedCodes);
    }

    private function expectCode($socket, array $expectedCodes): string {
        $response = '';
        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') {
                break;
            }
        }
        $code = (int) substr(trim($response), 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            throw new \RuntimeException('SMTP error: ' . trim($response));
        }
        return $response;
    }

    private function encodeHeader(string $value): string {
        $clean = str_replace(["\r", "\n"], '', $value);
        if (preg_match('/[^\x20-\x7E]/', $clean)) {
            return '=?UTF-8?B?' . base64_encode($clean) . '?=';
        }
        return $clean;
    }

    private function buildMimeMessage(
        string $fromEmail,
        string $fromName,
        string $toEmail,
        string $subject,
        string $htmlBody,
        string $plainBody,
        ?string $replyToEmail,
        ?string $replyToName
    ): string {
        $boundary = 'mr_' . bin2hex(random_bytes(12));
        $encodedFromName = $this->encodeHeader($fromName);
        $encodedSubject = $this->encodeHeader($subject);
        $date = date('r');
        $messageId = '<' . bin2hex(random_bytes(12)) . '@moviereview.local>';

        $headers = [
            "Date: {$date}",
            "Message-ID: {$messageId}",
            "From: {$encodedFromName} <{$fromEmail}>",
            "To: <{$toEmail}>",
            "Subject: {$encodedSubject}",
            'MIME-Version: 1.0',
            "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
        ];

        if ($replyToEmail && filter_var($replyToEmail, FILTER_VALIDATE_EMAIL)) {
            $safeReply = str_replace(["\r", "\n"], '', $replyToEmail);
            if ($replyToName) {
                $headers[] = 'Reply-To: ' . $this->encodeHeader($replyToName) . " <{$safeReply}>";
            } else {
                $headers[] = "Reply-To: <{$safeReply}>";
            }
        }

        $body = "--{$boundary}\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($plainBody)) . "\r\n"
            . "--{$boundary}\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($htmlBody)) . "\r\n"
            . "--{$boundary}--\r\n";

        return implode("\r\n", $headers) . "\r\n\r\n" . $body;
    }
}

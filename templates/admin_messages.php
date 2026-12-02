<?php
$totalCount = count($messages);
$unreadCount = 0;
$pendingCount = 0;
$acceptedCount = 0;
$rejectedCount = 0;
foreach ($messages as $m) {
    if (empty($m['is_read'])) { $unreadCount++; }
    $st = strtolower((string) ($m['status'] ?? 'pending'));
    if ($st === 'accepted') { $acceptedCount++; }
    elseif ($st === 'rejected') { $rejectedCount++; }
    else { $pendingCount++; }
}
?>
<section class="container admin-messages-section">
    <!-- Clean Page Header -->
    <div class="section-head manage-messages-head">
        <div>
            <h1 class="section-title"><i class="fa-solid fa-inbox" style="margin-right: 8px; color: var(--accent);"></i> Contact Messages</h1>
            <p class="manage-subtitle">Review user requests and feedback — accept, reject, or reply.</p>
        </div>
        <div class="manage-movies-top-actions">
            <button type="button" class="btn btn-ghost btn-sm mail-toggle-pill" onclick="toggleMailDrawer()" id="toggleMailDrawerBtn">
                <span class="mail-status-dot <?php echo !empty($mailConfigured) ? 'is-connected' : 'is-disconnected'; ?>"></span>
                <span><?php echo !empty($mailConfigured) ? htmlspecialchars($mailConfig['admin_email']) : 'Connect Gmail SMTP'; ?></span>
                <i class="fa-solid fa-gear" style="opacity: 0.7; margin-left: 4px;"></i>
            </button>
            <?php if ($unreadCount > 0): ?>
                <form method="post" action="index.php?action=messages" style="display:inline;">
                    <input type="hidden" name="mark_all_read" value="1">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                    <button type="submit" class="btn btn-emerald btn-sm"><i class="fa-solid fa-check-double" style="margin-right: 5px;"></i> Mark All Read</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert <?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>" role="status" style="margin-bottom: 18px;">
            <?php echo htmlspecialchars($flash['text']); ?>
        </div>
    <?php endif; ?>

    <!-- Collapsible Gmail SMTP Settings Drawer -->
    <div id="mailSettingsDrawer" class="mail-settings-card" style="display: <?php echo !empty($mailConfigured) ? 'none' : 'block'; ?>;">
        <div class="mail-settings-header">
            <div class="mail-settings-title-wrap">
                <span class="mail-status-dot <?php echo !empty($mailConfigured) ? 'is-connected' : 'is-disconnected'; ?>"></span>
                <div>
                    <h2 class="mail-settings-title">Gmail SMTP Settings</h2>
                    <p class="mail-settings-desc">
                        <?php if (!empty($mailConfigured)): ?>
                            Connected to <strong><?php echo htmlspecialchars($mailConfig['admin_email']); ?></strong> — status updates and replies are emailed automatically.
                        <?php else: ?>
                            Link your Gmail App Password to forward submissions and email Accept/Reject updates automatically.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <div class="mail-settings-actions">
                <?php if (!empty($mailConfigured)): ?>
                    <form method="post" action="index.php?action=messages" style="display:inline;">
                        <input type="hidden" name="send_test_email" value="1">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        <button type="submit" class="btn btn-emerald btn-sm"><i class="fa-solid fa-paper-plane" style="margin-right: 5px;"></i> Send Test Email</button>
                    </form>
                <?php endif; ?>
                <button type="button" class="btn btn-ghost btn-sm" onclick="toggleMailDrawer()">Close</button>
            </div>
        </div>

        <div class="mail-settings-body">
            <form method="post" action="index.php?action=messages" class="mail-settings-form">
                <input type="hidden" name="save_mail_settings" value="1">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

                <div class="mail-form-grid">
                    <div class="mail-field">
                        <label for="admin_email">Admin Real Email</label>
                        <input type="email" id="admin_email" name="admin_email" required placeholder="yourname@gmail.com" value="<?php echo htmlspecialchars($mailConfig['admin_email'] ?? ''); ?>">
                    </div>
                    <div class="mail-field">
                        <label for="smtp_username">SMTP Sender Gmail</label>
                        <input type="email" id="smtp_username" name="smtp_username" required placeholder="yourname@gmail.com" value="<?php echo htmlspecialchars($mailConfig['smtp_username'] ?? ''); ?>">
                    </div>
                    <div class="mail-field">
                        <label for="smtp_password">Google App Password (16 characters)</label>
                        <input type="password" id="smtp_password" name="smtp_password" autocomplete="new-password" placeholder="<?php echo !empty($mailConfig['smtp_password']) ? 'Saved (leave blank to keep current)' : 'xxxx xxxx xxxx xxxx'; ?>">
                    </div>
                    <div class="mail-field">
                        <label for="from_name">Sender Display Name</label>
                        <input type="text" id="from_name" name="from_name" placeholder="MovieReview" value="<?php echo htmlspecialchars($mailConfig['from_name'] ?? 'MovieReview'); ?>">
                    </div>
                </div>

                <div class="mail-form-grid mail-form-grid-3">
                    <div class="mail-field">
                        <label for="smtp_host">SMTP Host</label>
                        <input type="text" id="smtp_host" name="smtp_host" value="<?php echo htmlspecialchars($mailConfig['smtp_host'] ?? 'smtp.gmail.com'); ?>">
                    </div>
                    <div class="mail-field">
                        <label for="smtp_port">SMTP Port</label>
                        <input type="number" id="smtp_port" name="smtp_port" value="<?php echo (int)($mailConfig['smtp_port'] ?? 587); ?>">
                    </div>
                    <div class="mail-field">
                        <label for="smtp_encryption">Encryption</label>
                        <select id="smtp_encryption" name="smtp_encryption">
                            <option value="tls" <?php echo (($mailConfig['smtp_encryption'] ?? 'tls') === 'tls') ? 'selected' : ''; ?>>TLS (STARTTLS - Port 587)</option>
                            <option value="ssl" <?php echo (($mailConfig['smtp_encryption'] ?? '') === 'ssl') ? 'selected' : ''; ?>>SSL (Port 465)</option>
                        </select>
                    </div>
                </div>

                <div class="mail-settings-footer">
                    <label class="mail-enable-toggle">
                        <input type="checkbox" name="mail_enabled" value="1" <?php echo (!isset($mailConfig['enabled']) || !empty($mailConfig['enabled']) || empty($mailConfig['smtp_username'])) ? 'checked' : ''; ?>>
                        <span>Enable automatic email notifications</span>
                    </label>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-floppy-disk" style="margin-right: 5px;"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Clean Underline Filter Tabs -->
    <div class="messages-filter-bar" role="tablist" aria-label="Filter contact messages">
        <button type="button" class="msg-filter-tab is-active" data-msg-filter="all" role="tab" aria-selected="true">
            All <span class="tab-count"><?php echo $totalCount; ?></span>
        </button>
        <button type="button" class="msg-filter-tab" data-msg-filter="pending" role="tab" aria-selected="false">
            Pending <span class="tab-count"><?php echo $pendingCount; ?></span>
        </button>
        <button type="button" class="msg-filter-tab" data-msg-filter="accepted" role="tab" aria-selected="false">
            Accepted <span class="tab-count"><?php echo $acceptedCount; ?></span>
        </button>
        <button type="button" class="msg-filter-tab" data-msg-filter="rejected" role="tab" aria-selected="false">
            Rejected <span class="tab-count"><?php echo $rejectedCount; ?></span>
        </button>
        <?php if ($unreadCount > 0): ?>
            <button type="button" class="msg-filter-tab" data-msg-filter="unread" role="tab" aria-selected="false">
                Unread <span class="tab-count"><?php echo $unreadCount; ?></span>
            </button>
        <?php endif; ?>
    </div>

    <?php if (empty($messages)): ?>
        <div class="messages-empty-box">
            <i class="fa-regular fa-envelope-open" aria-hidden="true"></i>
            <h2>No contact messages yet</h2>
            <p>Customer submissions from the Contact Us form will appear here in real time.</p>
        </div>
    <?php else: ?>
        <!-- Clean 2-Zone Inbox List -->
        <div class="inbox-list" id="messagesTableBody">
            <?php foreach ($messages as $msg):
                $isRead = !empty($msg['is_read']);
                $hasReply = !empty($msg['reply_message']);
                $reqStatus = strtolower((string) ($msg['status'] ?? 'pending'));
                if (!in_array($reqStatus, array('pending', 'accepted', 'rejected'), true)) {
                    $reqStatus = 'pending';
                }
                $initial = strtoupper(mb_substr(trim((string) $msg['name']), 0, 1) ?: 'U');
            ?>
                <article class="inbox-item msg-row <?php echo !$isRead ? 'row-unread' : ''; ?>" data-status="<?php echo htmlspecialchars($reqStatus); ?>" data-unread="<?php echo !$isRead ? '1' : '0'; ?>">
                    <!-- Left Zone: Avatar + Meta + Content -->
                    <div class="inbox-item-main">
                        <div class="inbox-avatar" aria-hidden="true"><?php echo htmlspecialchars($initial); ?></div>
                        <div class="inbox-content">
                            <div class="inbox-meta-row">
                                <strong class="inbox-sender">
                                    <?php if (!$isRead): ?><span class="inbox-unread-dot" title="Unread"></span><?php endif; ?>
                                    <?php echo htmlspecialchars($msg['name']); ?>
                                </strong>
                                <?php if (!$isRead): ?>
                                    <span class="status-new-tag">New</span>
                                <?php endif; ?>
                                <span class="inbox-email"><?php echo htmlspecialchars($msg['email']); ?></span>
                                <span class="inbox-dot" aria-hidden="true">&middot;</span>
                                <span class="inbox-date"><?php echo !empty($msg['created_at']) ? htmlspecialchars(date('M j, Y · H:i', strtotime($msg['created_at']))) : '—'; ?></span>
                                <span class="status-tag is-<?php echo htmlspecialchars($reqStatus); ?>">
                                    <span class="status-dot" aria-hidden="true"></span>
                                    <?php echo ucfirst(htmlspecialchars($reqStatus)); ?>
                                </span>
                            </div>

                            <p class="inbox-message"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>

                            <?php if ($hasReply): ?>
                                <div class="admin-reply-box">
                                    <span class="admin-reply-label"><i class="fa-solid fa-reply" aria-hidden="true"></i> Admin reply<?php if (!empty($msg['replied_at'])): ?> · <?php echo htmlspecialchars(date('M j, H:i', strtotime($msg['replied_at']))); ?><?php endif; ?></span>
                                    <p class="admin-reply-text"><?php echo nl2br(htmlspecialchars($msg['reply_message'])); ?></p>
                                </div>
                            <?php endif; ?>

                            <!-- Collapsible Inline Reply Form -->
                            <div id="reply-container-<?php echo (int)$msg['message_id']; ?>" class="inline-reply-container" style="display: none;">
                                <form method="post" action="index.php?action=messages" class="inline-reply-form">
                                    <input type="hidden" name="reply_message_id" value="<?php echo (int)$msg['message_id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                    <div class="reply-top-row">
                                        <label for="reply_content_<?php echo (int)$msg['message_id']; ?>" class="reply-field-label">
                                            Reply to <?php echo htmlspecialchars($msg['name']); ?>
                                        </label>
                                        <select name="reply_status" class="reply-status-select" aria-label="Decision status">
                                            <option value="keep">Keep status (<?php echo ucfirst($reqStatus); ?>)</option>
                                            <option value="accepted" <?php echo $reqStatus === 'accepted' ? 'selected' : ''; ?>>Accept Request</option>
                                            <option value="rejected" <?php echo $reqStatus === 'rejected' ? 'selected' : ''; ?>>Reject Request</option>
                                            <option value="pending">Set Pending</option>
                                        </select>
                                    </div>
                                    <textarea id="reply_content_<?php echo (int)$msg['message_id']; ?>" name="reply_content" rows="2" required class="reply-textarea" placeholder="Write your response..."><?php echo htmlspecialchars($msg['reply_message'] ?? ''); ?></textarea>
                                    <div class="reply-form-actions">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-paper-plane" style="margin-right: 4px;"></i> <?php echo $hasReply ? 'Update Reply' : 'Send Reply'; ?>
                                        </button>
                                        <button type="button" class="btn btn-ghost btn-sm" onclick="toggleReplyForm(<?php echo (int)$msg['message_id']; ?>)">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right Zone: Single-Row Context-Aware Actions -->
                    <div class="inbox-item-actions">
                        <?php if ($reqStatus === 'pending'): ?>
                            <form method="post" action="index.php?action=messages" style="display:inline;">
                                <input type="hidden" name="update_status_id" value="<?php echo (int)$msg['message_id']; ?>">
                                <input type="hidden" name="request_status" value="accepted">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                <button type="submit" class="btn-decision is-accept" title="Accept request &amp; notify user">
                                    <i class="fa-solid fa-check"></i> Accept
                                </button>
                            </form>
                            <form method="post" action="index.php?action=messages" style="display:inline;">
                                <input type="hidden" name="update_status_id" value="<?php echo (int)$msg['message_id']; ?>">
                                <input type="hidden" name="request_status" value="rejected">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                <button type="submit" class="btn-decision is-reject" title="Reject request &amp; notify user">
                                    <i class="fa-solid fa-xmark"></i> Reject
                                </button>
                            </form>
                        <?php else: ?>
                            <button type="button" class="btn-decision is-neutral" onclick="toggleReplyForm(<?php echo (int)$msg['message_id']; ?>)">
                                <i class="fa-solid fa-reply"></i> <?php echo $hasReply ? 'Edit Reply' : 'Reply'; ?>
                            </button>
                        <?php endif; ?>

                        <?php if ($reqStatus === 'pending'): ?>
                            <button type="button" class="icon-action-btn" onclick="toggleReplyForm(<?php echo (int)$msg['message_id']; ?>)" title="Reply">
                                <i class="fa-solid fa-reply"></i>
                            </button>
                        <?php endif; ?>

                        <form method="post" action="index.php?action=messages" style="display:inline;">
                            <input type="hidden" name="toggle_read_id" value="<?php echo (int)$msg['message_id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                            <button type="submit" class="icon-action-btn" title="<?php echo $isRead ? 'Mark as Unread (New)' : 'Mark as Read'; ?>">
                                <i class="fa-regular <?php echo $isRead ? 'fa-envelope' : 'fa-envelope-open'; ?>"></i>
                            </button>
                        </form>

                        <form method="post" action="index.php?action=messages" style="display:inline;" onsubmit="return confirm('Delete this message from <?php echo htmlspecialchars($msg['name']); ?>?');">
                            <input type="hidden" name="delete_message_id" value="<?php echo (int)$msg['message_id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                            <button type="submit" class="icon-action-btn is-danger" title="Delete message">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>

            <div id="messagesFilterEmpty" class="messages-filter-empty" style="display:none;">
                No messages match this filter.
            </div>
        </div>
    <?php endif; ?>
</section>

<script>
function toggleReplyForm(id) {
    const el = document.getElementById('reply-container-' + id);
    if (!el) return;
    const willOpen = (el.style.display === 'none' || el.style.display === '');
    el.style.display = willOpen ? 'block' : 'none';
    if (willOpen) {
        const txt = document.getElementById('reply_content_' + id);
        if (txt) { txt.focus(); }
    }
}
function toggleMailDrawer() {
    const drawer = document.getElementById('mailSettingsDrawer');
    if (!drawer) return;
    drawer.style.display = (drawer.style.display === 'none' || drawer.style.display === '') ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('[data-msg-filter]');
    const rows = document.querySelectorAll('#messagesTableBody .msg-row');
    const emptyEl = document.getElementById('messagesFilterEmpty');
    if (!tabs.length || !rows.length) return;

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const filter = tab.getAttribute('data-msg-filter');
            tabs.forEach(function (t) {
                const active = (t === tab);
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            let visible = 0;
            rows.forEach(function (row) {
                const status = row.getAttribute('data-status');
                const unread = row.getAttribute('data-unread') === '1';
                const show = (filter === 'all') || (filter === 'unread' ? unread : status === filter);
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            if (emptyEl) {
                emptyEl.style.display = visible === 0 ? 'block' : 'none';
            }
        });
    });
});
</script>

<style>
.admin-messages-section { padding: 34px 24px 64px; max-width: 1080px; }
.manage-messages-head { align-items: flex-end; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.08); flex-wrap: wrap; gap: 12px; }
.manage-subtitle { margin: 4px 0 0; color: #8b9bb0; font-size: 13px; }
.manage-movies-top-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }

.mail-toggle-pill {
    display: inline-flex; align-items: center; gap: 8px;
    background: #101e2d; border: 1px solid rgba(255, 255, 255, 0.1);
    color: #cbd5e1; font-weight: 500;
}
.mail-toggle-pill:hover { background: #162739; border-color: rgba(255, 255, 255, 0.2); color: #ffffff; }

/* Minimal Underline Filter Tabs */
.messages-filter-bar {
    display: flex; gap: 4px; flex-wrap: wrap;
    margin-bottom: 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.msg-filter-tab {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 14px;
    background: transparent; border: none; border-bottom: 2px solid transparent;
    color: #8b9bb0; font-size: 13px; font-weight: 600; cursor: pointer;
    margin-bottom: -1px;
    transition: color 0.15s ease, border-color 0.15s ease;
}
.msg-filter-tab:hover { color: #e2e8f0; }
.msg-filter-tab.is-active { color: #ffffff; border-bottom-color: #f1f5f9; }
.tab-count {
    font-size: 11px; font-weight: 600;
    padding: 1px 6px; border-radius: 5px;
    background: rgba(255, 255, 255, 0.06); color: #94a3b8;
}
.msg-filter-tab.is-active .tab-count { background: rgba(255, 255, 255, 0.12); color: #f8fafc; }

/* Collapsible SMTP Drawer */
.mail-settings-card { background: #0f1d2c; border: 1px solid rgba(255, 255, 255, 0.09); border-radius: 10px; margin-bottom: 20px; overflow: hidden; }
.mail-settings-header { display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 14px 18px; flex-wrap: wrap; }
.mail-settings-title-wrap { display: flex; align-items: center; gap: 10px; }
.mail-status-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.mail-status-dot.is-connected { background: #34d399; }
.mail-status-dot.is-disconnected { background: #d97706; }
.mail-settings-title { margin: 0; font-size: 14.5px; color: #f8fafc; }
.mail-settings-desc { margin: 2px 0 0; font-size: 12.5px; color: #8b9bb0; }
.mail-settings-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
.mail-settings-body { padding: 16px 18px 18px; border-top: 1px solid rgba(255, 255, 255, 0.07); background: #0b1622; }
.mail-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px; }
.mail-form-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
.mail-field { display: flex; flex-direction: column; gap: 6px; }
.mail-field label { font-size: 12px; font-weight: 600; color: #94a3b8; }
.mail-field input, .mail-field select { background: #071019; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 6px; padding: 9px 12px; color: #f8fafc; font-size: 13px; outline: none; }
.mail-field input:focus, .mail-field select:focus { border-color: rgba(255, 255, 255, 0.35); }
.mail-settings-footer { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 4px; }
.mail-enable-toggle { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: #cbd5e1; cursor: pointer; }
@media (max-width: 720px) { .mail-form-grid, .mail-form-grid-3 { grid-template-columns: 1fr; } }

.messages-empty-box { padding: 56px 24px; text-align: center; background: #0f1d2c; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; color: #94a3b8; }
.messages-empty-box i { font-size: 28px; color: #64748b; margin-bottom: 12px; }
.messages-empty-box h2 { margin: 0 0 6px; font-size: 17px; color: #f1f5f9; }
.messages-empty-box p { margin: 0; font-size: 13px; }
.messages-filter-empty { padding: 36px 20px; text-align: center; color: #8b9bb0; font-size: 13px; }

/* Restrained Editorial Inbox List */
.inbox-list {
    background: #0d1a27;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    overflow: hidden;
}
.inbox-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    padding: 18px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    transition: background-color 0.15s ease;
}
.inbox-item:last-child { border-bottom: none; }
.inbox-item:hover { background: rgba(255, 255, 255, 0.018); }
.inbox-item.row-unread { background: rgba(255, 255, 255, 0.03); }

.inbox-item-main { display: flex; gap: 14px; flex: 1; min-width: 0; }
.inbox-avatar {
    width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
    background: #162638; border: 1px solid rgba(255, 255, 255, 0.09);
    color: #cbd5e1; font-size: 13px; font-weight: 700;
    display: grid; place-items: center; margin-top: 2px;
}

.inbox-content { flex: 1; min-width: 0; }
.inbox-meta-row {
    display: flex; align-items: center; flex-wrap: wrap; gap: 8px;
    margin-bottom: 6px; font-size: 12.5px;
}
.inbox-sender { display: inline-flex; align-items: center; gap: 6px; color: #f8fafc; font-size: 14px; font-weight: 600; }
.inbox-unread-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent, #e83e78); flex-shrink: 0; }
.status-new-tag { font-size: 10.5px; font-weight: 700; color: #f8fafc; background: rgba(232, 62, 120, 0.28); padding: 1px 6px; border-radius: 4px; letter-spacing: 0.02em; }
.inbox-email { color: #64748b; font-size: 12px; }
.inbox-dot { color: #475569; }
.inbox-date { color: #7c8ea3; font-size: 12px; }

/* Understated Status Tag (dot + muted label, no neon glow) */
.status-tag {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11.5px; font-weight: 600;
    padding: 2px 8px; border-radius: 6px;
    background: rgba(255, 255, 255, 0.05);
    color: #cbd5e1;
}
.status-dot { width: 6px; height: 6px; border-radius: 50%; }
.status-tag.is-pending .status-dot { background: #eab308; }
.status-tag.is-pending { color: #d6c896; }
.status-tag.is-accepted .status-dot { background: #22c55e; }
.status-tag.is-accepted { color: #a7d7b8; }
.status-tag.is-rejected .status-dot { background: #ef4444; }
.status-tag.is-rejected { color: #dba4a8; }

.inbox-message {
    margin: 0;
    color: #e2e8f0;
    font-size: 14px;
    line-height: 1.55;
    word-break: break-word;
}

.admin-reply-box {
    margin-top: 10px;
    padding: 9px 12px;
    background: rgba(255, 255, 255, 0.03);
    border-left: 2px solid rgba(255, 255, 255, 0.22);
    border-radius: 0 6px 6px 0;
}
.admin-reply-label {
    display: block;
    font-size: 11.5px;
    font-weight: 600;
    color: #94a3b8;
    margin-bottom: 3px;
}
.admin-reply-text {
    margin: 0;
    font-size: 13px;
    color: #cbd5e1;
    line-height: 1.45;
}

.inline-reply-container { margin-top: 12px; background: #0a1520; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; padding: 12px 14px; }
.reply-top-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 6px; }
.reply-field-label { font-size: 12px; font-weight: 600; color: #94a3b8; }
.reply-status-select { background: #071019; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 6px; padding: 5px 10px; color: #e2e8f0; font-size: 12px; font-weight: 600; outline: none; }
.reply-status-select:focus { border-color: rgba(255, 255, 255, 0.32); }
.reply-textarea { width: 100%; box-sizing: border-box; background: #071019; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 6px; padding: 8px 12px; color: #f8fafc; font: inherit; font-size: 13px; resize: vertical; outline: none; }
.reply-textarea:focus { border-color: rgba(255, 255, 255, 0.35); }
.reply-form-actions { display: flex; gap: 8px; margin-top: 8px; align-items: center; }

/* Clean, Calm, High-Craft Action Buttons */
.inbox-item-actions {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
.btn-decision {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 12px; border-radius: 6px;
    font-size: 12.5px; font-weight: 600; cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    white-space: nowrap;
}
/* Primary Accept: crisp solid light button */
.btn-decision.is-accept {
    background: #f1f5f9;
    border: 1px solid #f1f5f9;
    color: #0b1320;
}
.btn-decision.is-accept:hover {
    background: #ffffff;
    border-color: #ffffff;
}
/* Secondary Reject: quiet neutral ghost, subtle red only on hover */
.btn-decision.is-reject {
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #cbd5e1;
}
.btn-decision.is-reject:hover {
    background: rgba(239, 68, 68, 0.12);
    border-color: rgba(239, 68, 68, 0.4);
    color: #fca5a5;
}
/* Neutral Reply button */
.btn-decision.is-neutral {
    background: #142334;
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
}
.btn-decision.is-neutral:hover {
    background: #1b2f45;
    border-color: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.icon-action-btn {
    width: 31px; height: 31px; border-radius: 6px;
    display: grid; place-items: center;
    background: transparent; border: 1px solid transparent;
    color: #7c8ea3; font-size: 13px; cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.icon-action-btn:hover { background: rgba(255, 255, 255, 0.06); color: #f8fafc; }
.icon-action-btn.is-danger:hover { background: rgba(239, 68, 68, 0.12); color: #fca5a5; }

/* Restrained header action button (replaces loud neon green) */
.btn-emerald {
    background: #162638;
    color: #f1f5f9;
    border: 1px solid rgba(255, 255, 255, 0.14);
}
.btn-emerald:hover {
    background: #1e334a;
    border-color: rgba(255, 255, 255, 0.24);
    color: #ffffff;
}

@media (max-width: 780px) {
    .inbox-item { flex-direction: column; gap: 12px; }
    .inbox-item-actions { padding-left: 48px; }
}
</style>

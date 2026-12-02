<section class="container admin-messages-section">
    <div class="section-head manage-messages-head">
        <div>
            <h1 class="section-title">Contact Messages</h1>
            <p class="manage-subtitle">Messages submitted through the public contact form.</p>
        </div>
        <div class="manage-movies-top-actions">
            <a href="index.php?action=list" class="btn btn-dark btn-sm"><i class="fa-solid fa-film" style="margin-right: 6px;"></i> Manage Movies</a>
            <a href="index.php?action=manageReviews" class="btn btn-ghost btn-sm"><i class="fa-solid fa-comments" style="margin-right: 6px;"></i> Manage Reviews</a>
            <a href="index.php?action=games" class="btn btn-ghost btn-sm"><i class="fa-solid fa-eye" style="margin-right: 6px;"></i> Public Catalogue</a>
        </div>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert <?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>" role="status">
            <?php echo htmlspecialchars($flash['text']); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($messages)): ?>
        <div class="messages-empty-box">
            <i class="fa-regular fa-envelope-open" aria-hidden="true"></i>
            <h2>No contact messages yet</h2>
            <p>Submissions from the Contact Us page will appear here.</p>
        </div>
    <?php else: ?>
        <div class="messages-meta-count">
            <span><strong><?php echo count($messages); ?></strong> <?php echo count($messages) === 1 ? 'message' : 'messages'; ?> received</span>
        </div>
        <div class="messages-table-wrap">
            <table class="messages-table">
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Message</th>
                        <th>Received</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td class="msg-sender-col">
                                <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                                <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a>
                            </td>
                            <td class="msg-body-col"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                            <td class="msg-date-col"><?php echo !empty($msg['created_at']) ? htmlspecialchars(date('M j, Y H:i', strtotime($msg['created_at']))) : '—'; ?></td>
                            <td class="msg-action-col">
                                <form method="post" action="index.php?action=messages" onsubmit="return confirm('Delete this message?');">
                                    <input type="hidden" name="delete_message_id" value="<?php echo (int) $msg['message_id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm msg-delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<style>
.admin-messages-section { padding: 36px 24px 64px; }
.manage-messages-head { align-items: flex-end; margin-bottom: 22px; padding-bottom: 18px; border-bottom: 1px solid #1e2d3d; flex-wrap: wrap; gap: 12px; }
.manage-subtitle { margin: 4px 0 0; color: #8ea0b2; font-size: 13px; }
.manage-movies-top-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
.messages-meta-count { margin-bottom: 12px; font-size: 13px; color: #94a3b8; }
.messages-meta-count strong { color: #f1f5f9; }
.messages-empty-box { padding: 48px 24px; text-align: center; background: #0d1d2d; border: 1px solid #1e2d3d; border-radius: 10px; color: #94a3b8; }
.messages-empty-box i { font-size: 28px; color: #64748b; margin-bottom: 10px; }
.messages-empty-box h2 { margin: 0 0 6px; font-size: 18px; color: #f1f5f9; }
.messages-empty-box p { margin: 0; font-size: 13px; }
.messages-table-wrap { background: #0d1d2d; border: 1px solid #1e2d3d; border-radius: 10px; overflow-x: auto; }
.messages-table { width: 100%; border-collapse: collapse; text-align: left; }
.messages-table th { padding: 12px 16px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #94a3b8; background: #0a1724; border-bottom: 1px solid #1e2d3d; }
.messages-table td { padding: 14px 16px; border-bottom: 1px solid #16283b; vertical-align: top; font-size: 13px; color: #cbd5e1; }
.messages-table tr:last-child td { border-bottom: none; }
.msg-sender-col { min-width: 170px; }
.msg-sender-col strong { display: block; color: #f8fafc; margin-bottom: 2px; }
.msg-sender-col a { color: #e83e78; text-decoration: none; font-size: 12px; }
.msg-sender-col a:hover { text-decoration: underline; }
.msg-body-col { min-width: 280px; line-height: 1.5; color: #cbd5e1; }
.msg-date-col { white-space: nowrap; color: #8ea0b2; font-size: 12px; }
.msg-action-col { text-align: right; white-space: nowrap; }
.msg-delete-btn:hover { border-color: rgba(248, 113, 113, 0.5); color: #fca5a5; }
</style>

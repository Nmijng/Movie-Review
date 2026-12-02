<?php $persistentReviewId = (int)($r['review_id'] ?? 0); $likedByCurrentUser = $persistentReviewId && !empty($currentUsername) && $gameController->hasLikedReview($currentUsername, $persistentReviewId); ?>
<article<?php if ($persistentReviewId > 0): ?> id="review-<?php echo $persistentReviewId; ?>"<?php endif; ?> class="review-card<?php echo !empty($r['is_target_highlight']) ? ' is-target-highlight' : ''; ?>" data-review-id="<?php echo $persistentReviewId; ?>" data-rating="<?php echo (int)$r['rating']; ?>">
    <header class="review-header">
        <div class="review-avatar" aria-hidden="true"><?php echo strtoupper(substr(htmlspecialchars($r['user']), 0, 1)); ?></div>
        <div class="review-author">
            <span class="review-user"><?php echo htmlspecialchars($r['user']); ?></span>
            <span class="review-date"><?php echo htmlspecialchars($r['date']); ?></span>
        </div>
        <div class="review-header-right">
            <span class="review-stars">
                <?php for ($i = 1; $i <= (int)$r['rating']; $i++): ?><span class="star star-full">&#9733;</span><?php endfor; ?>
                <?php for ($i = ((int)$r['rating']) + 1; $i <= 5; $i++): ?><span class="star star-empty">&#9733;</span><?php endfor; ?>
            </span>
            <span class="review-status"><?php echo htmlspecialchars($r['status']); ?></span>
            <?php if (!empty($r['is_own_preview'])): ?>
                <span class="review-own-note">Visible only to you</span>
            <?php endif; ?>
        </div>
    </header>
    <h3 class="review-title"><?php echo htmlspecialchars($r['title']); ?></h3>
    <?php $hasSpoiler = !empty($r['spoiler']); ?>
    <div class="review-content-wrap<?php echo $hasSpoiler ? ' is-spoiler-blurred' : ''; ?>">
        <?php if ($hasSpoiler): ?>
            <button type="button" class="review-spoiler-btn" data-reveal-spoiler>
                <i class="fas fa-eye" aria-hidden="true"></i> Spoiler Warning &middot; Reveal Review
            </button>
        <?php endif; ?>
        <p class="review-content-short"><?php echo htmlspecialchars($r['content']); ?></p>
        <p class="review-content-full" style="display:none;"><?php echo htmlspecialchars($r['content']); ?></p>
    </div>
    <div class="review-actions">
        <button type="button" class="btn btn-ghost btn-sm review-toggle">Read More</button>
        <?php if ($persistentReviewId): ?>
            <form method="post" action="index.php?action=toggleReviewLike" class="review-like-form"><input type="hidden" name="review_id" value="<?php echo $persistentReviewId; ?>"><input type="hidden" name="movie_id" value="<?php echo (int)$game['game_id']; ?>"><button type="submit" class="btn btn-ghost btn-sm review-like-persistent <?php echo $likedByCurrentUser ? 'is-liked' : ''; ?>"><i class="<?php echo $likedByCurrentUser ? 'fas' : 'far'; ?> fa-heart"></i> <?php echo $likedByCurrentUser ? 'Liked' : 'Like'; ?> (<?php echo (int)$r['likes']; ?>)</button></form>
            <?php if (!empty($currentUsername)): ?><form method="post" action="index.php?action=addReviewComment" class="review-comment-form"><input type="hidden" name="review_id" value="<?php echo $persistentReviewId; ?>"><input type="hidden" name="movie_id" value="<?php echo (int)$game['game_id']; ?>"><input name="content" maxlength="1000" required placeholder="Write a comment"><button class="btn btn-ghost btn-sm">Comment</button></form><?php endif; ?>

            <?php if (($r['status'] ?? '') === 'Pending' && !empty($isAdminUser)): ?>
                <form method="post" action="index.php?action=acceptReview" class="review-action-form">
                    <input type="hidden" name="review_id" value="<?php echo $persistentReviewId; ?>">
                    <input type="hidden" name="movie_id" value="<?php echo (int)$game['game_id']; ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Accept</button>
                </form>
                <form method="post" action="index.php?action=rejectReview" class="review-action-form">
                    <input type="hidden" name="review_id" value="<?php echo $persistentReviewId; ?>">
                    <input type="hidden" name="movie_id" value="<?php echo (int)$game['game_id']; ?>">
                    <button type="submit" class="btn btn-dark btn-sm">Reject</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
        <button type="button" class="btn btn-ghost btn-sm" data-review-helpful>Helpful (<?php echo (int)$r['helpful']; ?>)</button>
        <button type="button" class="btn btn-ghost btn-sm" data-review-like>♥ Like (<?php echo (int)$r['likes']; ?>)</button>
        <button type="button" class="btn btn-ghost btn-sm" data-review-report>Report</button>
    </div>
</article>

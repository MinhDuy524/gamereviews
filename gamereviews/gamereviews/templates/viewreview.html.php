<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = !empty($_SESSION['user_id']);
$currentUserRole = $_SESSION['role'] ?? 'guest';
$isAdmin = ($currentUserRole === 'admin');
$currentUserId = (int)($_SESSION['user_id'] ?? 0);
$isAuthor = ($isLoggedIn && (int)$review['user_id'] === $currentUserId);
?>
<article class="single-review">
    <div class="single-header">
        <a href="index.php" class="back-link">&larr; Back to all reviews</a>
        
        <!-- Moderation notification banner if not approved -->
        <?php if ($review['status'] === 'pending'): ?>
            <div class="batch-action-bar" style="margin-bottom: 1.5rem;">
                <span>&#9203; <strong>Review is Pending Moderation:</strong> This critique has not yet been approved for public display on the homepage.</span>
                <?php if ($isAdmin): ?>
                    <form action="manage.php" method="POST" style="margin: 0;">
                        <input type="hidden" name="action" value="approve">
                        <input type="hidden" name="id" value="<?= $review['id'] ?>">
                        <input type="hidden" name="return_tab" value="pending">
                        <button type="submit" class="btn btn-approve btn-sm">&#9989; Approve Live Now</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php elseif ($review['status'] === 'rejected'): ?>
            <div class="rejection-reason-box" style="margin-bottom: 1.5rem;">
                <strong>&#10060; Review Submission Rejected.</strong>
                <?php if (!empty($review['rejection_reason'])): ?>
                    <div>Feedback Reason: <?= e($review['rejection_reason']) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <h1><?= e($review['title']) ?></h1>
        <div class="single-meta">
            <span class="category-badge"><?= e($review['category_name']) ?></span>
            <?= renderStars((int)$review['rating']) ?>
            <?= renderStatusBadge($review['status'], $review['rejection_reason'] ?? null) ?>
            <span>
                <?= ($review['author_role'] === 'admin') ? '[Admin]' : '[Reviewer]' ?>: 
                <strong><?= e($review['author_name']) ?></strong> (<?= e($review['author_email']) ?>)
            </span>
            <span>Submitted: <?= date('M d, Y, g:i a', strtotime($review['created_at'])) ?></span>
        </div>
    </div>

    <div class="single-body">
        <h2>Editorial Critique &amp; Analysis</h2>
        <div class="critique-content">
            <?= nl2br(e($review['review_text'])) ?>
        </div>
    </div>

    <div class="single-footer">
        <a href="index.php" class="btn btn-secondary">Back to Reviews</a>
        
        <!-- Edit permission: Strictly Admin only -->
        <?php if ($isAdmin): ?>
            <a href="editreview.php?id=<?= $review['id'] ?>" class="btn btn-warning">&#9999;&#65039; Edit Review</a>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
            <form action="deletereview.php" method="POST" style="display:inline;" onsubmit="return confirm('Confirm Admin Delete: Are you sure you want to permanently remove this review?');">
                <input type="hidden" name="id" value="<?= $review['id'] ?>">
                <button type="submit" class="btn btn-danger">&#128465; Delete Review (Admin)</button>
            </form>
        <?php endif; ?>
    </div>
</article>

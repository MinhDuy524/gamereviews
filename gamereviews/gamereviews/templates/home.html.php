<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = !empty($_SESSION['user_id']);
$currentUserRole = $_SESSION['role'] ?? 'guest';
$isAdmin = ($currentUserRole === 'admin');
$currentUserId = (int)($_SESSION['user_id'] ?? 0);
$isMyPosts = ($viewMode === 'my_posts');
?>
<section class="hero-banner">
    <div class="hero-content">
        <h1>Discover &amp; Share Honest Game Reviews</h1>
        <p>Explore in-depth critiques, scores, and gameplay impressions curated by our community and moderated by editorial staff.</p>
        
        <?php if (!$isLoggedIn): ?>
            <div style="margin-top: 1.25rem;">
                <a href="login.php" class="btn btn-primary">&#128273; Sign In to Submit Reviews</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- VIEW SWITCHER BAR FOR AUTHENTICATED USERS -->
<?php if ($isLoggedIn): ?>
    <section class="view-switcher-bar" style="margin-bottom: 1.5rem; display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="index.php" class="btn <?= !$isMyPosts ? 'btn-primary' : 'btn-secondary' ?>">
            &#127760; Public Reviews (Approved)
        </a>
        <a href="index.php?view=my_posts" class="btn <?= $isMyPosts ? 'btn-primary' : 'btn-secondary' ?>">
            &#128221; My Submissions <?= ($myPostCount > 0) ? "($myPostCount)" : "" ?>
        </a>
        <?php if ($isAdmin): ?>
            <a href="manage.php" class="btn btn-warning" style="margin-left: auto;">
                &#128737; Review Moderation Dashboard
            </a>
        <?php endif; ?>
    </section>
<?php endif; ?>

<!-- GENRE / CATEGORY FILTER -->
<section class="filter-bar">
    <form action="index.php" method="GET" class="filter-form">
        <?php if ($isMyPosts): ?>
            <input type="hidden" name="view" value="my_posts">
        <?php endif; ?>
        <label for="category_id" class="filter-label">Filter by Genre / Category:</label>
        <select name="category_id" id="category_id" onchange="this.form.submit()">
            <option value="">-- All Categories (<?= count($reviews) ?> reviews) --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($selectedCategory == $cat['id']) ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($selectedCategory): ?>
            <a href="index.php<?= $isMyPosts ? '?view=my_posts' : '' ?>" class="btn btn-secondary btn-sm">Clear Filter</a>
        <?php endif; ?>
    </form>
</section>

<section class="reviews-section" aria-labelledby="reviews-heading">
    <h2 id="reviews-heading" class="sr-only">List of Game Reviews</h2>

    <?php if (empty($reviews)): ?>
        <div class="empty-state">
            <p>
                <?php if ($isMyPosts): ?>
                    You have not submitted any reviews in this category yet. Submit your first game critique!
                <?php else: ?>
                    No game reviews found in this category.
                <?php endif; ?>
            </p>
            <?php if ($isLoggedIn): ?>
                <a href="addreview.php" class="btn btn-primary">+ Submit a Review</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">&#128273; Sign In to Post Reviews</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="reviews-grid">
            <?php foreach ($reviews as $review): ?>
                <?php
                    $titleLower = strtolower($review['title']);
                    $bgGrad = 'linear-gradient(135deg, #1e1b4b, #311042)';
                    $icon = '&#127918;';
                    $subTitle = 'GAME CRITIQUE';
                    
                    if (strpos($titleLower, 'forza') !== false) {
                        $bgGrad = 'linear-gradient(135deg, #7c2d12, #ea580c 60%, #1e1b4b)';
                        $icon = '&#127950;';
                        $subTitle = 'HORIZON 5 EXPEDITION';
                    } elseif (strpos($titleLower, 'hades') !== false) {
                        $bgGrad = 'linear-gradient(135deg, #022c22, #047857 50%, #111827)';
                        $icon = '&#9889;';
                        $subTitle = 'MYTHOLOGY ROGUELIKE';
                    } elseif (strpos($titleLower, 'resident evil') !== false || strpos($titleLower, 'silent hill') !== false) {
                        $bgGrad = 'linear-gradient(135deg, #450a0a, #991b1b 50%, #050505)';
                        $icon = '&#129503;';
                        $subTitle = 'SURVIVAL HORROR';
                    } elseif (strpos($titleLower, 'cyberpunk') !== false) {
                        $bgGrad = 'linear-gradient(135deg, #050814, #0891b2 50%, #ec4899)';
                        $icon = '&#127750;';
                        $subTitle = 'NIGHT CITY 2.0';
                    } elseif (strpos($titleLower, 'elden ring') !== false || strpos($titleLower, 'wukong') !== false) {
                        $bgGrad = 'linear-gradient(135deg, #1c1608, #d97706 50%, #0f0a02)';
                        $icon = '&#9876;';
                        $subTitle = 'ACTION MASTERPIECE';
                    }
                ?>
                <article class="review-card">
                    <div class="card-media" style="background: <?= $bgGrad ?>; position: relative;">
                        <div class="game-poster-content" style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 15px; color: #fff;">
                            <div style="font-size: 2.8rem; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.6)); margin-bottom: 4px;"><?= $icon ?></div>
                            <div style="font-size: 1.15rem; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; text-shadow: 0 2px 6px rgba(0,0,0,0.8); line-height: 1.2; max-width: 90%;">
                                <?= e($review['title']) ?>
                            </div>
                            <div style="font-size: 0.72rem; font-weight: 700; letter-spacing: 2px; color: rgba(255,255,255,0.85); margin-top: 6px; text-transform: uppercase; border-top: 1px solid rgba(255,255,255,0.25); padding-top: 4px;">
                                <?= $subTitle ?>
                            </div>
                        </div>

                        <span class="category-badge"><?= e($review['category_name']) ?></span>
                    </div>

                    <div class="card-body">
                        <div class="card-header">
                            <h3 class="card-title"><?= e($review['title']) ?></h3>
                            <?= renderStars((int)$review['rating']) ?>
                        </div>

                        <!-- Moderation Status Badge (shown on My Submissions or for Admin) -->
                        <?php if ($isMyPosts || $isAdmin): ?>
                            <div style="margin-bottom: 8px;">
                                <?= renderStatusBadge($review['status'], $review['rejection_reason'] ?? null) ?>
                                <?php if ($review['status'] === 'rejected' && !empty($review['rejection_reason'])): ?>
                                    <div style="font-size:0.8rem; color:#fca5a5; margin-top:4px;">
                                        &#9888; Rejection Reason: <?= e($review['rejection_reason']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="card-meta">
                            <span class="meta-author">
                                <?= ($review['author_role'] === 'admin') ? '&#128081; [Admin]' : '&#128100; [Reviewer]' ?>: 
                                <strong><?= e($review['author_name']) ?></strong>
                            </span>
                            <span class="meta-date">&#128197; <?= date('M d, Y', strtotime($review['created_at'])) ?></span>
                        </div>
                        <p class="card-text">
                            <?= nl2br(e(substr($review['review_text'], 0, 150))) ?><?= strlen($review['review_text']) > 150 ? '...' : '' ?>
                        </p>
                    </div>

                    <div class="card-actions">
                        <a href="viewreview.php?id=<?= $review['id'] ?>" class="btn btn-info btn-sm">&#128214; Read Full</a>

                        <!-- Edit permission: Strictly Admin only -->
                        <?php if ($isAdmin): ?>
                            <a href="editreview.php?id=<?= $review['id'] ?>" class="btn btn-warning btn-sm">&#9999;&#65039; Edit</a>
                        <?php endif; ?>

                        <!-- Delete permission: Admin only -->
                        <?php if ($isAdmin): ?>
                            <form action="deletereview.php" method="POST" class="delete-form" onsubmit="return confirm('Confirm Admin Delete: Are you sure you want to permanently remove this review?');">
                                <input type="hidden" name="id" value="<?= $review['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">&#128465; Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

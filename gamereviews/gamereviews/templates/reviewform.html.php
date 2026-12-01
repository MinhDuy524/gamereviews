<?php
$isLoggedIn = !empty($_SESSION['user_id']);
$currentUserRole = $_SESSION['role'] ?? 'guest';
$isAdmin = ($currentUserRole === 'admin');
$currentUserId = $_SESSION['user_id'] ?? 1;
$isEditing = !empty($review['id']);
?>
<section class="form-container">
    <div class="form-header">
        <h1><?= e($formTitle) ?></h1>
        <p>
            <?php if ($isAdmin): ?>
                Publish reviews directly with administrator privileges or update existing database entries.
            <?php else: ?>
                Fill out the game critique details below. Your submission will be inspected by an administrator before appearing live on the homepage.
            <?php endif; ?>
        </p>
    </div>

    <!-- Student submission workflow notice -->
    <?php if (!$isAdmin): ?>
        <div class="batch-action-bar" style="background: rgba(99, 102, 241, 0.12); border-color: rgba(99, 102, 241, 0.4); color: #c7d2fe; margin-bottom: 1.5rem;">
            <span>&#8505;&#65039; <strong>Submission Workflow:</strong> After submission, your review will enter <strong>Pending Approval</strong>. An administrator will review your critique and approve it for publication on the homepage.</span>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <p><strong>Please correct the following errors:</strong></p>
            <ul style="margin-left: 20px; margin-top: 6px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="app-form" novalidate>
        <?php if ($isEditing): ?>
            <input type="hidden" name="id" value="<?= e($review['id']) ?>">
            <input type="hidden" name="existing_image" value="<?= e($review['image'] ?? 'default_game.jpg') ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="title">Game Title: <span class="required">*</span></label>
            <input type="text" id="title" name="title" value="<?= e($review['title'] ?? '') ?>" required maxlength="200" placeholder="e.g. Black Myth: Wukong, Elden Ring...">
            <small class="form-help">Enter the official video game title.</small>
        </div>

        <div class="form-row">
            <div class="form-group col-half">
                <label for="category_id">Genre / Category: <span class="required">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select a Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (($review['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($isAdmin): ?>
                <div class="form-group col-half">
                    <label for="user_id">Publish As Author (Admin Authority): <span class="required">*</span></label>
                    <select id="user_id" name="user_id" required>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= (($review['user_id'] ?? $currentUserId) == $u['id']) ? 'selected' : '' ?>>
                                <?= ($u['role'] === 'admin') ? '[Admin]' : '[Reviewer]' ?> <?= e($u['username']) ?> (<?= e($u['email']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="form-group col-half">
                    <label>Submitting Author:</label>
                    <input type="text" value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>" disabled style="background:#1a1f30; color:#94a3b8; cursor:not-allowed;">
                </div>
            <?php endif; ?>
        </div>

        <div class="form-row">
            <div class="form-group col-half">
                <label for="rating">Rating Score (1 to 10): <span class="required">*</span></label>
                <input type="number" id="rating" name="rating" min="1" max="10" value="<?= e($review['rating'] ?? '9') ?>" required>
                <small class="form-help">1 = Terrible, 5 = Average, 10 = Masterpiece.</small>
            </div>

            <div class="form-group col-half">
                <label for="image">Cover Screenshot (Optional):</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <small class="form-help">Supported: JPG, PNG, WEBP. Default high-definition poster used if omitted.</small>
            </div>
        </div>

        <?php if ($isAdmin && $isEditing): ?>
            <!-- Admin can adjust moderation status during edit -->
            <div class="form-group">
                <label for="status">Moderation Status (Administrator Control):</label>
                <select id="status" name="status">
                    <option value="approved" <?= (($review['status'] ?? '') === 'approved') ? 'selected' : '' ?>>&#9989; Approved (Visible to Public)</option>
                    <option value="pending" <?= (($review['status'] ?? '') === 'pending') ? 'selected' : '' ?>>&#9203; Pending Approval (Awaiting Moderation)</option>
                    <option value="rejected" <?= (($review['status'] ?? '') === 'rejected') ? 'selected' : '' ?>>&#10060; Rejected</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="review_text">Review Critique &amp; Gameplay Analysis: <span class="required">*</span></label>
            <textarea id="review_text" name="review_text" rows="8" required placeholder="Write your gameplay impressions, mechanics breakdown, graphics, and evaluation..."><?= e($review['review_text'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <?= $isEditing ? 'Save Changes' : ($isAdmin ? 'Publish Review' : 'Submit Review for Moderation') ?>
            </button>
            <a href="index.php" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</section>

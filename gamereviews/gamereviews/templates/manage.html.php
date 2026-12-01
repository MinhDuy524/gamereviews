<?php
/**
 * templates/manage.html.php
 * -------------------------
 * Admin Review Moderation & Approval Dashboard Template.
 * Fully styled with self-contained CSS to guarantee instant rendering without browser cache delay.
 */
?>
<style>
/* ==========================================================================
   Self-Contained Styles for Review Moderation Dashboard
   ========================================================================== */

.moderation-header {
    margin-bottom: 2rem;
}

.mod-headline {
    display: flex;
    align-items: center;
    gap: 18px;
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(99, 102, 241, 0.1) 100%);
    border: 1px solid rgba(245, 158, 11, 0.35);
    border-radius: 14px;
    padding: 1.5rem 1.75rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.mod-icon-badge {
    font-size: 2.2rem;
    width: 60px;
    height: 60px;
    background: rgba(245, 158, 11, 0.18);
    border: 1px solid rgba(245, 158, 11, 0.45);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #f59e0b;
}

.mod-headline h1 {
    font-size: 1.85rem;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 6px 0;
    letter-spacing: -0.5px;
}

.mod-subtitle {
    color: #cbd5e1;
    font-size: 0.95rem;
    margin: 0;
    line-height: 1.5;
}

/* KPI Stats Grid - 5 Columns */
.mod-stats-grid {
    display: grid !important;
    grid-template-columns: repeat(5, 1fr) !important;
    gap: 14px !important;
    margin-bottom: 2rem !important;
}

@media (max-width: 1100px) {
    .mod-stats-grid {
        grid-template-columns: repeat(3, 1fr) !important;
    }
}
@media (max-width: 768px) {
    .mod-stats-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}
@media (max-width: 500px) {
    .mod-stats-grid {
        grid-template-columns: 1fr !important;
    }
}

.stat-card {
    background: #141824 !important;
    border: 1px solid #2a334a !important;
    border-radius: 12px !important;
    padding: 16px 18px !important;
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
    text-decoration: none !important;
    position: relative !important;
    overflow: hidden !important;
    transition: all 0.25s ease !important;
    box-sizing: border-box !important;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
}

.stat-icon {
    font-size: 1.7rem;
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.1;
    color: #ffffff;
}

.stat-label {
    font-size: 0.82rem;
    color: #94a3b8;
    font-weight: 600;
    margin-top: 4px;
}

.stat-pending {
    border-color: rgba(245, 158, 11, 0.45) !important;
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.12) 0%, #141824 100%) !important;
}
.stat-pending .stat-icon { background: rgba(245, 158, 11, 0.2); }
.stat-pending .stat-number { color: #fbbf24; }
.stat-pending.stat-active {
    border-color: #f59e0b !important;
    box-shadow: 0 0 20px rgba(245, 158, 11, 0.35) !important;
}

.stat-approved {
    border-color: rgba(16, 185, 129, 0.35) !important;
}
.stat-approved .stat-icon { background: rgba(16, 185, 129, 0.15); }
.stat-approved .stat-number { color: #6ee7b7; }
.stat-approved.stat-active {
    border-color: #10b981 !important;
    box-shadow: 0 0 20px rgba(16, 185, 129, 0.3) !important;
}

.stat-rejected {
    border-color: rgba(239, 68, 68, 0.35) !important;
}
.stat-rejected .stat-icon { background: rgba(239, 68, 68, 0.15); }
.stat-rejected .stat-number { color: #fca5a5; }
.stat-rejected.stat-active {
    border-color: #ef4444 !important;
    box-shadow: 0 0 20px rgba(239, 68, 68, 0.3) !important;
}

.stat-messages {
    border-color: rgba(99, 102, 241, 0.4) !important;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, #141824 100%) !important;
}
.stat-messages .stat-icon { background: rgba(99, 102, 241, 0.2); }
.stat-messages .stat-number { color: #a5b4fc; }
.stat-messages.stat-active {
    border-color: #6366f1 !important;
    box-shadow: 0 0 20px rgba(99, 102, 241, 0.4) !important;
}

.stat-total {
    border-color: rgba(148, 163, 184, 0.3) !important;
}
.stat-total .stat-icon { background: rgba(148, 163, 184, 0.12); }
.stat-total .stat-number { color: #e2e8f0; }
.stat-total.stat-active {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 20px rgba(148, 163, 184, 0.3) !important;
}

.stat-badge-pulse {
    position: absolute;
    top: 8px;
    right: 8px;
    background: #ef4444;
    color: #fff;
    font-size: 0.65rem;
    font-weight: 800;
    padding: 2px 7px;
    border-radius: 999px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    animation: pulse-badge 2s infinite ease-in-out;
}

@keyframes pulse-badge {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.08); opacity: 0.85; }
}

/* Mod Controls & Tabs */
.mod-controls-bar {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 16px !important;
    margin-bottom: 1.75rem !important;
    background: #141824 !important;
    border: 1px solid #2a334a !important;
    border-radius: 12px !important;
    padding: 12px 18px !important;
    box-sizing: border-box !important;
}

.mod-tabs {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    flex-wrap: wrap !important;
}

.tab-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 9px 15px !important;
    border-radius: 8px !important;
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    color: #94a3b8 !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    transition: all 0.2s ease !important;
}

.tab-btn:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.06) !important;
}

.tab-btn.active {
    color: #ffffff !important;
    background: #22293f !important;
    border-color: #3b4668 !important;
}

.tab-btn-inbox.active {
    color: #ffffff !important;
    background: #312e81 !important;
    border-color: #6366f1 !important;
}

.tab-count {
    background: rgba(255, 255, 255, 0.12);
    font-size: 0.75rem;
    padding: 2px 7px;
    border-radius: 999px;
    font-weight: 700;
}

.mod-filter-form .filter-inputs {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
}

.input-search {
    width: 220px !important;
    height: 38px !important;
    padding: 0 12px !important;
    background: #0b0e17 !important;
    border: 1px solid #2a334a !important;
    border-radius: 8px !important;
    font-size: 0.88rem !important;
    color: #fff !important;
    box-sizing: border-box !important;
}

.input-search:focus {
    border-color: #6366f1 !important;
    outline: none !important;
}

.select-category {
    height: 38px !important;
    padding: 0 12px !important;
    background: #0b0e17 !important;
    border: 1px solid #2a334a !important;
    border-radius: 8px !important;
    font-size: 0.88rem !important;
    color: #fff !important;
    box-sizing: border-box !important;
}

/* Batch Action Bar */
.batch-action-bar {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(16, 185, 129, 0.1) 100%) !important;
    border: 1px solid rgba(245, 158, 11, 0.4) !important;
    border-radius: 12px !important;
    padding: 14px 20px !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    margin-bottom: 1.5rem !important;
    color: #fde68a !important;
    font-size: 0.92rem !important;
}

/* Submissions Cards List */
.mod-cards-grid {
    display: flex !important;
    flex-direction: column !important;
    gap: 20px !important;
}

.mod-card {
    background: #141824 !important;
    border: 1px solid #2a334a !important;
    border-radius: 12px !important;
    padding: 22px 24px !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4) !important;
    transition: border-color 0.2s ease !important;
    box-sizing: border-box !important;
}

.mod-card:hover {
    border-color: #435072 !important;
}

.status-border-pending {
    border-left: 6px solid #f59e0b !important;
}

.status-border-approved {
    border-left: 6px solid #10b981 !important;
}

.status-border-rejected {
    border-left: 6px solid #ef4444 !important;
}

.status-border-message {
    border-left: 6px solid #6366f1 !important;
}

.mod-card-top {
    display: flex !important;
    justify-content: space-between !important;
    align-items: flex-start !important;
    border-bottom: 1px solid #2a334a !important;
    padding-bottom: 14px !important;
    margin-bottom: 16px !important;
    gap: 16px !important;
}

.student-author-info {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
}

.student-avatar-icon {
    font-size: 1.5rem;
    width: 42px;
    height: 42px;
    background: rgba(99, 102, 241, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(99, 102, 241, 0.3);
    flex-shrink: 0;
}

.student-name strong {
    font-size: 1.05rem;
    color: #ffffff;
}

.role-tag-admin {
    font-size: 0.75rem;
    color: #f87171;
    font-weight: 700;
    margin-left: 4px;
}

.role-tag-student {
    font-size: 0.75rem;
    color: #818cf8;
    font-weight: 700;
    margin-left: 4px;
}

.student-meta {
    font-size: 0.82rem;
    color: #94a3b8;
    margin-top: 3px;
}

/* Status Badges */
.badge-status {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 5px 12px !important;
    border-radius: 999px !important;
    font-size: 0.82rem !important;
    font-weight: 700 !important;
    white-space: nowrap !important;
}

.status-pending {
    background: rgba(245, 158, 11, 0.15) !important;
    border: 1px solid rgba(245, 158, 11, 0.5) !important;
    color: #fbbf24 !important;
}

.status-approved {
    background: rgba(16, 185, 129, 0.15) !important;
    border: 1px solid rgba(16, 185, 129, 0.5) !important;
    color: #6ee7b7 !important;
}

.status-rejected {
    background: rgba(239, 68, 68, 0.15) !important;
    border: 1px solid rgba(239, 68, 68, 0.5) !important;
    color: #fca5a5 !important;
}

.status-unread {
    background: rgba(239, 68, 68, 0.15) !important;
    border: 1px solid rgba(239, 68, 68, 0.5) !important;
    color: #f87171 !important;
}

.status-read {
    background: rgba(16, 185, 129, 0.15) !important;
    border: 1px solid rgba(16, 185, 129, 0.5) !important;
    color: #6ee7b7 !important;
}

.mod-game-header {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 12px !important;
}

.mod-game-title {
    font-size: 1.35rem;
    font-weight: 800;
    margin: 0;
}

.mod-game-title a {
    color: #ffffff;
    text-decoration: none;
    transition: color 0.2s;
}

.mod-game-title a:hover {
    color: #f59e0b;
}

.mod-game-tags {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

.student-critique-box {
    background: rgba(11, 14, 23, 0.75) !important;
    border: 1px solid #242c3f !important;
    border-radius: 8px !important;
    padding: 14px 18px !important;
    margin-bottom: 16px !important;
}

.critique-label {
    font-size: 0.8rem;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.critique-content-text {
    font-size: 0.96rem;
    line-height: 1.65;
    color: #e2e8f0;
}

.rejection-reason-box {
    background: rgba(239, 68, 68, 0.12) !important;
    border: 1px solid rgba(239, 68, 68, 0.4) !important;
    border-radius: 8px !important;
    padding: 10px 16px !important;
    color: #fca5a5 !important;
    font-size: 0.88rem !important;
    margin-bottom: 16px !important;
}

/* Card Actions */
.mod-card-actions {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 12px !important;
    padding-top: 14px !important;
    border-top: 1px solid #2a334a !important;
}

.actions-left, .actions-right {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
}

.btn-approve {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    padding: 9px 18px !important;
    border-radius: 8px !important;
    border: none !important;
    cursor: pointer !important;
    box-shadow: 0 2px 10px rgba(16, 185, 129, 0.35) !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
}

.btn-approve:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.5) !important;
}

.btn-reject {
    background: rgba(239, 68, 68, 0.12) !important;
    border: 1px solid rgba(239, 68, 68, 0.45) !important;
    color: #f87171 !important;
    font-weight: 700 !important;
    padding: 9px 16px !important;
    border-radius: 8px !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
}

.btn-reject:hover {
    background: #ef4444 !important;
    color: #ffffff !important;
}

.published-pill {
    font-size: 0.85rem;
    font-weight: 700;
    color: #6ee7b7;
    background: rgba(16, 185, 129, 0.12);
    border: 1px solid rgba(16, 185, 129, 0.3);
    padding: 6px 12px;
    border-radius: 6px;
}

/* Modal Dialog */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 16px;
}

.modal-card {
    background: linear-gradient(145deg, #161b2a 0%, #111422 100%);
    border: 1px solid #2e3852;
    border-radius: 16px;
    width: 100%;
    max-width: 540px;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
    overflow: hidden;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    border-bottom: 1px solid #2a334a;
}

.modal-header h3 {
    margin: 0;
    color: #ffffff;
    font-size: 1.25rem;
}

.modal-close {
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 1.8rem;
    cursor: pointer;
    line-height: 1;
}

.modal-close:hover {
    color: #ffffff;
}

.modal-body {
    padding: 20px 24px;
}

.modal-textarea {
    width: 100% !important;
    background: #0b0e17 !important;
    border: 1px solid #2e3852 !important;
    border-radius: 8px !important;
    color: #fff !important;
    padding: 12px !important;
    font-family: inherit !important;
    font-size: 0.92rem !important;
    box-sizing: border-box !important;
    margin-top: 6px;
}

.quick-reasons {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 10px;
}

.btn-sample-reason {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #cbd5e1;
    font-size: 0.78rem;
    padding: 4px 10px;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-sample-reason:hover {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
}

.modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #2a334a;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}
</style>

<section class="moderation-header">
    <div class="mod-headline">
        <div class="mod-icon-badge">&#128737;</div>
        <div>
            <h1>Review Inspection &amp; Approval Dashboard</h1>
            <p class="mod-subtitle">Inspect game critiques submitted by students and community reviewers before publishing live on Game Reviews Hub.</p>
        </div>
    </div>
</section>

<!-- NOTICE BANNER FOR NEW UNREAD CONTACT MESSAGES -->
<?php if ($unreadMessagesCount > 0 && $tab !== 'messages'): ?>
    <div class="batch-action-bar" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(245, 158, 11, 0.15) 100%) !important; border-color: rgba(99, 102, 241, 0.5) !important; color: #c7d2fe !important; margin-bottom: 1.5rem !important;">
        <span>&#9993; <strong>Notice:</strong> You have <strong><?= $unreadMessagesCount ?> new student inquiry message(s)</strong> received from the Contact Admin portal!</span>
        <a href="manage.php?tab=messages" class="btn btn-primary btn-sm">&#128065; Open Student Messages (<?= $unreadMessagesCount ?>)</a>
    </div>
<?php endif; ?>

<!-- 1. KPI METRICS OVERVIEW (5 Columns) -->
<section class="mod-stats-grid">
    <a href="manage.php?tab=pending" class="stat-card stat-pending <?= ($tab === 'pending') ? 'stat-active' : '' ?>">
        <div class="stat-icon">&#9203;</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['pending'] ?></span>
            <span class="stat-label">Pending Approval</span>
        </div>
        <?php if ($stats['pending'] > 0): ?>
            <span class="stat-badge-pulse">Needs Review</span>
        <?php endif; ?>
    </a>

    <a href="manage.php?tab=approved" class="stat-card stat-approved <?= ($tab === 'approved') ? 'stat-active' : '' ?>">
        <div class="stat-icon">&#9989;</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['approved'] ?></span>
            <span class="stat-label">Approved Live</span>
        </div>
    </a>

    <a href="manage.php?tab=rejected" class="stat-card stat-rejected <?= ($tab === 'rejected') ? 'stat-active' : '' ?>">
        <div class="stat-icon">&#10060;</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['rejected'] ?></span>
            <span class="stat-label">Rejected</span>
        </div>
    </a>

    <!-- New prominent KPI card for Contact Messages -->
    <a href="manage.php?tab=messages" class="stat-card stat-messages <?= ($tab === 'messages') ? 'stat-active' : '' ?>">
        <div class="stat-icon">&#9993;</div>
        <div class="stat-info">
            <span class="stat-number"><?= $unreadMessagesCount ?></span>
            <span class="stat-label">Student Inquiries</span>
        </div>
        <?php if ($unreadMessagesCount > 0): ?>
            <span class="stat-badge-pulse" style="background:#6366f1;">New Msg!</span>
        <?php endif; ?>
    </a>

    <a href="manage.php?tab=all" class="stat-card stat-total <?= ($tab === 'all') ? 'stat-active' : '' ?>">
        <div class="stat-icon">&#128202;</div>
        <div class="stat-info">
            <span class="stat-number"><?= $stats['total'] ?></span>
            <span class="stat-label">Total Reviews</span>
        </div>
    </a>
</section>

<!-- 2. NAVIGATION TABS & FILTER BAR -->
<section class="mod-controls-bar">
    <div class="mod-tabs">
        <a href="manage.php?tab=pending" class="tab-btn <?= ($tab === 'pending') ? 'active' : '' ?>">
            &#9203; Pending Approval <span class="tab-count"><?= $stats['pending'] ?></span>
        </a>
        <a href="manage.php?tab=approved" class="tab-btn <?= ($tab === 'approved') ? 'active' : '' ?>">
            &#9989; Approved <span class="tab-count"><?= $stats['approved'] ?></span>
        </a>
        <a href="manage.php?tab=rejected" class="tab-btn <?= ($tab === 'rejected') ? 'active' : '' ?>">
            &#10060; Rejected <span class="tab-count"><?= $stats['rejected'] ?></span>
        </a>
        <a href="manage.php?tab=all" class="tab-btn <?= ($tab === 'all') ? 'active' : '' ?>">
            &#128193; All Reviews <span class="tab-count"><?= $stats['total'] ?></span>
        </a>
        <a href="manage.php?tab=messages" class="tab-btn tab-btn-inbox <?= ($tab === 'messages') ? 'active' : '' ?>" style="border-left: 1px solid #3b4668; margin-left: 6px; padding-left: 14px;">
            &#9993; Student Messages <span class="tab-count" style="background: <?= $unreadMessagesCount > 0 ? '#ef4444' : 'rgba(255,255,255,0.12)' ?>;"><?= $unreadMessagesCount ?></span>
        </a>
    </div>

    <?php if ($tab !== 'messages'): ?>
        <form action="manage.php" method="GET" class="mod-filter-form">
            <input type="hidden" name="tab" value="<?= e($tab) ?>">
            <div class="filter-inputs">
                <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search title or author..." class="input-search">
                <select name="category_id" onchange="this.form.submit()" class="select-category">
                    <option value="">-- All Categories --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($selectedCategory == $cat['id']) ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <?php if (!empty($search) || !empty($selectedCategory)): ?>
                    <a href="manage.php?tab=<?= e($tab) ?>" class="btn btn-secondary btn-sm">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    <?php endif; ?>
</section>

<!-- Batch action bar if pending reviews exist -->
<?php if ($tab === 'pending' && $stats['pending'] > 1): ?>
    <div class="batch-action-bar">
        <span>There are <strong><?= $stats['pending'] ?> reviews</strong> awaiting your inspection.</span>
        <form action="manage.php" method="POST" onsubmit="return confirm('Are you sure you want to approve all <?= $stats['pending'] ?> pending reviews at once?');">
            <input type="hidden" name="action" value="approve_all">
            <input type="hidden" name="return_tab" value="pending">
            <button type="submit" class="btn btn-success btn-sm">&#9889; Batch Approve All Pending</button>
        </form>
    </div>
<?php endif; ?>

<!-- 3. TAB: STUDENT CONTACT INQUIRIES INBOX -->
<?php if ($tab === 'messages'): ?>
    <section class="mod-reviews-list">
        <div style="margin-bottom: 1.25rem;">
            <h2 style="font-size: 1.35rem; color: #fff; margin-bottom: 4px;">&#9993; Student &amp; Viewer Inquiry Inbox</h2>
            <p style="color: #94a3b8; font-size: 0.9rem; margin: 0;">These messages were submitted privately by students through the <strong>Contact Admin</strong> page.</p>
        </div>

        <?php if (empty($contactMessages)): ?>
            <div class="empty-state mod-empty">
                <div style="font-size: 3rem; margin-bottom: 12px;">&#128236;</div>
                <h3>Admin Inbox is Empty!</h3>
                <p>No contact messages or inquiries have been received from students yet.</p>
            </div>
        <?php else: ?>
            <div class="mod-cards-grid">
                <?php foreach ($contactMessages as $msg): ?>
                    <?php $isUnread = ($msg['status'] === 'unread'); ?>
                    <article class="mod-card <?= $isUnread ? 'status-border-pending' : 'status-border-message' ?>">
                        <div class="mod-card-top">
                            <div class="student-author-info">
                                <span class="student-avatar-icon">&#9993;</span>
                                <div>
                                    <div class="student-name">
                                        <strong><?= e($msg['name']) ?></strong>
                                        <span style="font-size: 0.85rem; color: #94a3b8; font-weight: normal;">(<?= e($msg['email']) ?>)</span>
                                    </div>
                                    <div class="student-meta">
                                        <span>&#128197; Received: <?= date('M d, Y, g:i a', strtotime($msg['created_at'])) ?></span> &bull; 
                                        <span><strong>Ticket #<?= $msg['id'] ?></strong></span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <?php if ($isUnread): ?>
                                    <span class="badge-status status-unread">&#9203; New / Unread</span>
                                <?php else: ?>
                                    <span class="badge-status status-read">&#9989; Read</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mod-card-body">
                            <h3 style="font-size: 1.25rem; color: #f59e0b; margin-bottom: 10px;">
                                Subject: <?= e($msg['subject']) ?>
                            </h3>
                            <div class="student-critique-box">
                                <div class="critique-label">&#128221; Inquiry Message Body:</div>
                                <div class="critique-content-text" style="font-size: 1rem; color: #f1f5f9;">
                                    <?= nl2br(e($msg['message'])) ?>
                                </div>
                            </div>
                        </div>

                        <div class="mod-card-actions">
                            <div class="actions-left">
                                <a href="mailto:<?= e($msg['email']) ?>?subject=Re:%20<?= urlencode($msg['subject']) ?>" class="btn btn-primary btn-sm">
                                    &#9993; Reply via Email (<?= e($msg['email']) ?>)
                                </a>
                                <?php if ($isUnread): ?>
                                    <form action="manage.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="mark_read">
                                        <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                        <input type="hidden" name="return_tab" value="messages">
                                        <button type="submit" class="btn btn-secondary btn-sm">&#9989; Mark as Read</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                            <div class="actions-right">
                                <form action="manage.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this inquiry message permanently?');">
                                    <input type="hidden" name="action" value="delete_message">
                                    <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                    <input type="hidden" name="return_tab" value="messages">
                                    <button type="submit" class="btn btn-danger btn-sm">&#128465; Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<!-- 4. TAB: REVIEW SUBMISSIONS FOR INSPECTION -->
<?php else: ?>
    <section class="mod-reviews-list">
        <?php if (empty($reviews)): ?>
            <div class="empty-state mod-empty">
                <div style="font-size: 3rem; margin-bottom: 12px;">&#127881;</div>
                <h3>No reviews found in this category!</h3>
                <p>
                    <?php if ($tab === 'pending'): ?>
                        Excellent! There are currently no pending student submissions awaiting moderation.
                    <?php elseif ($tab === 'rejected'): ?>
                        There are currently no rejected reviews in the system.
                    <?php else: ?>
                        No reviews match your current search and filter criteria.
                    <?php endif; ?>
                </p>
                <a href="manage.php?tab=all" class="btn btn-secondary">View All Submissions</a>
            </div>
        <?php else: ?>
            <div class="mod-cards-grid">
                <?php foreach ($reviews as $rev): ?>
                    <?php
                        $isPending = ($rev['status'] === 'pending');
                        $isApproved = ($rev['status'] === 'approved');
                        $isRejected = ($rev['status'] === 'rejected');
                    ?>
                    <article class="mod-card <?= 'status-border-' . $rev['status'] ?>">
                        <!-- Card Top Header: Student Author & Moderation Status -->
                        <div class="mod-card-top">
                            <div class="student-author-info">
                                <span class="student-avatar-icon">&#128100;</span>
                                <div>
                                    <div class="student-name">
                                        <strong><?= e($rev['author_name']) ?></strong>
                                        <?php if ($rev['author_role'] === 'admin'): ?>
                                            <span class="role-tag-admin">[Admin]</span>
                                        <?php else: ?>
                                            <span class="role-tag-student">[Student Reviewer]</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="student-meta">
                                        <span>&#9993; <?= e($rev['author_email']) ?></span> &bull; 
                                        <span>&#128197; Submitted: <?= date('M d, Y, g:i a', strtotime($rev['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="mod-status-container">
                                <?= renderStatusBadge($rev['status'], $rev['rejection_reason'] ?? null) ?>
                            </div>
                        </div>

                        <!-- Card Body: Student Review Content for Inspection -->
                        <div class="mod-card-body">
                            <div class="mod-game-header">
                                <h3 class="mod-game-title">
                                    <a href="viewreview.php?id=<?= $rev['id'] ?>" target="_blank" title="Inspect full review page">
                                        <?= e($rev['title']) ?> &nearr;
                                    </a>
                                </h3>
                                <div class="mod-game-tags">
                                    <span class="category-badge"><?= e($rev['category_name']) ?></span>
                                    <?= renderStars((int)$rev['rating']) ?>
                                </div>
                            </div>

                            <!-- Critique Text Box -->
                            <div class="student-critique-box">
                                <div class="critique-label">&#128221; Submitted Critique &amp; Analysis:</div>
                                <div class="critique-content-text" id="critique-<?= $rev['id'] ?>">
                                    <?= nl2br(e($rev['review_text'])) ?>
                                </div>
                            </div>

                            <!-- Rejection note if previously rejected -->
                            <?php if ($isRejected && !empty($rev['rejection_reason'])): ?>
                                <div class="rejection-reason-box">
                                    <strong>&#9888; Previous Rejection Reason:</strong> <?= e($rev['rejection_reason']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Card Footer: Action Buttons -->
                        <div class="mod-card-actions">
                            <div class="actions-left">
                                <?php if ($isPending): ?>
                                    <!-- APPROVE BUTTON -->
                                    <form action="manage.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="id" value="<?= $rev['id'] ?>">
                                        <input type="hidden" name="return_tab" value="<?= e($tab) ?>">
                                        <button type="submit" class="btn btn-approve">
                                            &#9989; Approve Review
                                        </button>
                                    </form>

                                    <!-- REJECT BUTTON -->
                                    <button type="button" class="btn btn-reject" onclick="openRejectDialog(<?= $rev['id'] ?>, '<?= e(addslashes($rev['title'])) ?>')">
                                        &#10060; Reject Submission
                                    </button>
                                <?php elseif ($isApproved): ?>
                                    <span class="published-pill">&#127760; Published Live on Homepage</span>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="openRejectDialog(<?= $rev['id'] ?>, '<?= e(addslashes($rev['title'])) ?>')">
                                        Revoke / Reject
                                    </button>
                                <?php elseif ($isRejected): ?>
                                    <form action="manage.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="id" value="<?= $rev['id'] ?>">
                                        <input type="hidden" name="return_tab" value="<?= e($tab) ?>">
                                        <button type="submit" class="btn btn-approve btn-sm">
                                            &#128260; Re-Approve Review
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <div class="actions-right">
                                <a href="editreview.php?id=<?= $rev['id'] ?>" class="btn btn-warning btn-sm" title="Edit review content before approval">
                                    &#9999;&#65039; Edit Review
                                </a>
                                <form action="manage.php" method="POST" style="display:inline;" onsubmit="return confirm('Confirm Admin Deletion: Are you sure you want to permanently delete this submission?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $rev['id'] ?>">
                                    <input type="hidden" name="return_tab" value="<?= e($tab) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete permanently">
                                        &#128465; Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<!-- MODAL DIALOG: INPUT REJECTION REASON -->
<div id="rejectModal" class="modal-backdrop" style="display:none;">
    <div class="modal-card">
        <div class="modal-header">
            <h3>&#10060; Reject Review Submission</h3>
            <button type="button" class="modal-close" onclick="closeRejectDialog()">&times;</button>
        </div>
        <form action="manage.php" method="POST">
            <input type="hidden" name="action" value="reject">
            <input type="hidden" name="id" id="rejectReviewId" value="0">
            <input type="hidden" name="return_tab" value="<?= e($tab) ?>">

            <div class="modal-body">
                <p>Review: <strong id="rejectGameTitle" style="color:#f59e0b;">...</strong></p>
                <div class="form-group" style="margin-top:14px;">
                    <label for="rejection_reason"><strong>Enter Reason for Rejection (Feedback for Author):</strong></label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="4" class="modal-textarea" required placeholder="e.g. The critique is too brief, lacks gameplay mechanics analysis, or includes inaccurate information..."></textarea>
                </div>
                <div class="quick-reasons">
                    <span style="font-size:0.8rem; color:#94a3b8;">Quick template reasons:</span>
                    <button type="button" class="btn-sample-reason" onclick="setReason('The critique is too brief; please provide an in-depth analysis of gameplay mechanics and visuals.')">Lacks Details</button>
                    <button type="button" class="btn-sample-reason" onclick="setReason('The submission contains inaccurate gameplay mechanics or release information.')">Inaccurate Info</button>
                    <button type="button" class="btn-sample-reason" onclick="setReason('The cover screenshot is blurry or unrelated to the featured title.')">Image Issue</button>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeRejectDialog()">Cancel</button>
                <button type="submit" class="btn btn-danger">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>

<script>
function openRejectDialog(id, title) {
    document.getElementById('rejectReviewId').value = id;
    document.getElementById('rejectGameTitle').textContent = title;
    document.getElementById('rejection_reason').value = '';
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectDialog() {
    document.getElementById('rejectModal').style.display = 'none';
}

function setReason(text) {
    document.getElementById('rejection_reason').value = text;
}

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    var modal = document.getElementById('rejectModal');
    if (e.target === modal) {
        closeRejectDialog();
    }
});
</script>

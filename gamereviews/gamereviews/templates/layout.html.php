<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = !empty($_SESSION['user_id']);
$currentUser = $_SESSION['username'] ?? '';
$currentRole = $_SESSION['role'] ?? 'guest';
$isAdmin = ($currentRole === 'admin');
$isReviewer = ($currentRole === 'reviewer');

// Count reviews pending moderation and contact inquiries for administrator
$pendingCount = 0;
$unreadMessagesCount = 0;
if ($isAdmin && isset($pdo)) {
    require_once __DIR__ . '/../includes/DatabaseFunctions.php';
    $pendingCount = countPendingReviews($pdo);
    $unreadMessagesCount = countUnreadContactMessages($pdo);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Game Reviews Hub - Video game critiques, community ratings, and moderation system.">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Game Reviews Hub' ?> - Video Game Portal</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <style>
        .site-header {
            background-color: rgba(20, 24, 36, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #2a334a;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
        }

        .main-nav ul {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 18px;
            margin: 0;
            padding: 0;
        }

        /* Clean Borderless Navigation Links (No Boxes / No Frames) */
        .nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: auto;
            padding: 6px 4px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            color: #94a3b8;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            transition: color 0.2s ease;
            white-space: nowrap;
            gap: 6px;
        }

        .nav-btn:hover {
            color: #ffffff !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .nav-btn.active {
            color: #ffffff !important;
            background: transparent !important;
            border: none !important;
            font-weight: 700;
            box-shadow: none !important;
        }

        .nav-btn-manage {
            color: #f59e0b !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .nav-btn-manage:hover,
        .nav-btn-manage.active {
            color: #fbbf24 !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .nav-btn-inquiries {
            color: #818cf8 !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .nav-btn-inquiries:hover,
        .nav-btn-inquiries.active {
            color: #a5b4fc !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* User Identity (Clean, No Box / Border) */
        .user-pill {
            display: inline-flex;
            align-items: center;
            height: auto;
            padding: 6px 4px;
            font-size: 0.88rem;
            font-weight: 600;
            white-space: nowrap;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .user-pill.pill-reviewer {
            color: #c7d2fe;
            background: transparent !important;
            border: none !important;
        }

        .user-pill.pill-admin {
            color: #fca5a5;
            background: transparent !important;
            border: none !important;
        }

        /* Action Buttons (Clean, No Box / Border) */
        .btn-nav-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: auto;
            padding: 6px 4px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
            white-space: nowrap;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .btn-nav-logout {
            color: #94a3b8;
            background: transparent !important;
            border: none !important;
        }

        .btn-nav-logout:hover {
            color: #ef4444 !important;
            background: transparent !important;
            border: none !important;
        }

        .btn-nav-signin {
            color: #818cf8;
            background: transparent !important;
            border: none !important;
        }

        .btn-nav-signin:hover {
            color: #ffffff !important;
            background: transparent !important;
            border: none !important;
        }

        .badge-pending-count {
            background: #ef4444;
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            margin-left: 2px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <header class="site-header">
        <div class="container header-inner">
            <div class="logo">
                <a href="index.php" aria-label="Game Reviews Hub Homepage">
                    <span class="logo-icon">&#127918;</span> 
                    <strong>GameReviews</strong><span class="logo-accent">Hub</span>
                </a>
            </div>
            <nav class="main-nav" aria-label="Main Navigation">
                <ul>
                    <!-- 1. Home / Reviews -->
                    <li>
                        <a href="index.php" class="nav-btn <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">Home / Reviews</a>
                    </li>

                    <!-- 2. Create/Submit Review: Displayed when authenticated -->
                    <?php if ($isAdmin): ?>
                        <li>
                            <a href="addreview.php" class="nav-btn <?= (basename($_SERVER['PHP_SELF']) == 'addreview.php') ? 'active' : '' ?>">+ Create Review</a>
                        </li>
                    <?php elseif ($isReviewer): ?>
                        <li>
                            <a href="addreview.php" class="nav-btn <?= (basename($_SERVER['PHP_SELF']) == 'addreview.php') ? 'active' : '' ?>">+ Submit Review</a>
                        </li>
                    <?php endif; ?>

                    <!-- 3. Moderation Dashboard for Administrator / Contact for Reviewers -->
                    <?php if (!$isAdmin): ?>
                        <li>
                            <a href="contact.php" class="nav-btn <?= (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : '' ?>">Contact Admin</a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="manage.php" class="nav-btn nav-btn-manage <?= (basename($_SERVER['PHP_SELF']) == 'manage.php' && ($_GET['tab'] ?? '') !== 'messages') ? 'active' : '' ?>">
                                <span>&#128737; Moderate Reviews</span>
                                <?php if ($pendingCount > 0): ?>
                                    <span class="badge-pending-count" title="<?= $pendingCount ?> review(s) awaiting approval"><?= $pendingCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li>
                            <a href="manage.php?tab=messages" class="nav-btn nav-btn-inquiries <?= (basename($_SERVER['PHP_SELF']) == 'manage.php' && ($_GET['tab'] ?? '') === 'messages') ? 'active' : '' ?>">
                                <span>&#9993; Inquiries</span>
                                <?php if ($unreadMessagesCount > 0): ?>
                                    <span class="badge-pending-count" style="background:#6366f1;"><?= $unreadMessagesCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- 4. Profile & Sign In / Log Out -->
                    <?php if ($isLoggedIn): ?>
                        <li>
                            <div class="user-pill <?= ($isAdmin) ? 'pill-admin' : 'pill-reviewer' ?>">
                                <?= ($isAdmin) ? '&#128081; Admin:' : '&#128100; Reviewer:' ?>&nbsp;<strong><?= htmlspecialchars($currentUser) ?></strong>
                            </div>
                        </li>
                        <li>
                            <a href="logout.php" class="btn-nav-action btn-nav-logout">Logout</a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="login.php" class="btn-nav-action btn-nav-signin">&#128273; Sign In</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main-content" class="container main-content">
        <?php if (!empty($flashMessage)): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($flashMessage) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($_SESSION['flash']) ?>
                <?php unset($_SESSION['flash']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <?= $output ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>&copy; <?= date('Y') ?> <strong>Game Reviews Hub</strong>. COMP1841 Coursework Project.</p>
            <p class="footer-meta">University of Greenwich Computing Programme.</p>
        </div>
    </footer>
</body>
</html>

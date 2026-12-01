<?php
/**
 * index.php
 * ---------
 * Main controller for the Game Reviews Hub home page.
 * Displays approved reviews to the public.
 * When logged in as student/reviewer, allows viewing "My Submissions"
 * to monitor approval progress (Pending / Approved / Rejected).
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = !empty($_SESSION['user_id']);
$currentUserId = $_SESSION['user_id'] ?? null;
$currentUserRole = $_SESSION['role'] ?? 'guest';
$isAdmin = ($currentUserRole === 'admin');

$viewMode = $_GET['view'] ?? 'public';
$selectedCategory = isset($_GET['category_id']) && is_numeric($_GET['category_id']) ? (int)$_GET['category_id'] : null;

try {
    $categories = findAll($pdo, 'categories');

    // Count user's personal posts if logged in
    $myPostCount = 0;
    if ($isLoggedIn) {
        $stmtMy = query($pdo, "SELECT COUNT(*) FROM `reviews` WHERE `user_id` = :uid", ['uid' => $currentUserId]);
        $myPostCount = (int)$stmtMy->fetchColumn();
    }

    if ($viewMode === 'my_posts' && $isLoggedIn) {
        // Show all submissions by current reviewer
        $reviews = getReviewsWithJoins($pdo, $selectedCategory, 'all', $currentUserId);
        $title = "My Submissions - Game Reviews Hub";
    } else {
        // Public homepage: only approved reviews are displayed
        $reviews = getReviewsWithJoins($pdo, $selectedCategory, 'approved');
        $title = "Video Game Reviews & Ratings";
    }

    $flashMessage = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    $errorMessage = $_SESSION['errorMessage'] ?? null;
    unset($_SESSION['errorMessage']);

    ob_start();
    include __DIR__ . '/../templates/home.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = "An Error Occurred";
    $output = "<h2>Database Query Error:</h2><p>" . e($e->getMessage()) . "</p>";
}

include __DIR__ . '/../templates/layout.html.php';

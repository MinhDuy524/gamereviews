<?php
/**
 * manage.php
 * ----------
 * Admin Review Moderation & Approval Dashboard.
 * Allows Administrators to:
 * - Inspect submissions from students/reviewers (title, category, rating, full critique).
 * - Approve reviews with 1 click to publish them live to the public homepage.
 * - Reject reviews with constructive feedback/reasoning for the student author.
 * - View & manage student contact inquiries dispatched through the Contact Admin portal.
 * - Edit or delete inappropriate submissions.
 * - Monitor aggregated moderation statistics (Pending, Approved, Rejected, Total).
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

// Strict Access Control: Admin only
if (empty($_SESSION['user_id'])) {
    $_SESSION['errorMessage'] = "Authentication Required: Please sign in as an Administrator to access the moderation dashboard.";
    header('Location: login.php');
    exit();
}

$currentUserRole = $_SESSION['role'] ?? 'reviewer';
if ($currentUserRole !== 'admin') {
    $_SESSION['errorMessage'] = "Access Denied: Only Administrators possess the authority to inspect and approve reviews.";
    header('Location: index.php');
    exit();
}

// Handle Moderation & Message Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $returnTab = $_POST['return_tab'] ?? 'pending';

    if ($action === 'approve' && $id > 0) {
        $review = findById($pdo, 'reviews', 'id', $id);
        if ($review) {
            approveReview($pdo, $id);
            $_SESSION['flash'] = "Review '" . $review['title'] . "' has been approved and published to the public homepage.";
        }
    } elseif ($action === 'reject' && $id > 0) {
        $review = findById($pdo, 'reviews', 'id', $id);
        if ($review) {
            $reason = trim($_POST['rejection_reason'] ?? 'The content does not meet the publication quality standards.');
            if ($reason === '') {
                $reason = 'Content does not meet the publication quality standards.';
            }
            rejectReview($pdo, $id, $reason);
            $_SESSION['flash'] = "Review '" . $review['title'] . "' has been rejected. Reason recorded: \"" . htmlspecialchars($reason) . "\"";
        }
    } elseif ($action === 'delete' && $id > 0) {
        $review = findById($pdo, 'reviews', 'id', $id);
        if ($review) {
            delete($pdo, 'reviews', 'id', $id);
            if (!empty($review['image']) && $review['image'] !== 'default_game.jpg') {
                $imagePath = __DIR__ . '/images/' . $review['image'];
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
            $_SESSION['flash'] = "Review '" . $review['title'] . "' has been permanently deleted.";
        }
    } elseif ($action === 'approve_all') {
        $stmt = query($pdo, "UPDATE `reviews` SET `status` = 'approved', `rejection_reason` = NULL WHERE `status` = 'pending'");
        $count = $stmt->rowCount();
        $_SESSION['flash'] = "Batch Action Completed: $count pending review(s) approved and published live!";
    } elseif ($action === 'mark_read' && $id > 0) {
        update($pdo, 'contact_messages', 'id', ['id' => $id, 'status' => 'read']);
        $_SESSION['flash'] = "Message #$id marked as read.";
    } elseif ($action === 'delete_message' && $id > 0) {
        delete($pdo, 'contact_messages', 'id', $id);
        $_SESSION['flash'] = "Message #$id has been deleted from inbox.";
    }

    header('Location: manage.php?tab=' . urlencode($returnTab));
    exit();
}

// Aggregated Moderation Statistics
$stats = getModerationStats($pdo);
$unreadMessagesCount = countUnreadContactMessages($pdo);

// Determine active tab
$tab = $_GET['tab'] ?? '';
if (!in_array($tab, ['pending', 'approved', 'rejected', 'all', 'messages'], true)) {
    // Default to 'pending' if pending submissions exist, otherwise 'all'
    $tab = ($stats['pending'] > 0) ? 'pending' : 'all';
}

$selectedCategory = isset($_GET['category_id']) && is_numeric($_GET['category_id']) ? (int)$_GET['category_id'] : null;
$search = trim($_GET['search'] ?? '');

try {
    $categories = findAll($pdo, 'categories');
    $statusFilter = ($tab === 'all') ? 'all' : $tab;
    $reviews = getReviewsWithJoins($pdo, $selectedCategory, $statusFilter, null, $search);
    $contactMessages = ($tab === 'messages') ? getContactMessages($pdo) : [];

    $title = "Review Moderation Dashboard";

    $flashMessage = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    $errorMessage = $_SESSION['errorMessage'] ?? null;
    unset($_SESSION['errorMessage']);

    ob_start();
    include __DIR__ . '/../templates/manage.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = "Database Error";
    $output = "<h2>Database Query Error:</h2><p>" . e($e->getMessage()) . "</p>";
}

include __DIR__ . '/../templates/layout.html.php';

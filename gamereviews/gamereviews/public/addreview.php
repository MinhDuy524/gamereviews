<?php
/**
 * addreview.php
 * -------------
 * Controller for publishing or submitting a game review.
 * Workflow:
 * - Admin reviews are published directly (status = 'approved').
 * - Student/Reviewer submissions are sent for moderation (status = 'pending').
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

// Authentication Required
if (empty($_SESSION['user_id'])) {
    $_SESSION['errorMessage'] = "Authentication Required: Please sign in to submit game reviews.";
    header('Location: login.php');
    exit();
}

$currentUserId   = (int)$_SESSION['user_id'];
$currentUserRole = $_SESSION['role'] ?? 'reviewer';
$isAdmin         = ($currentUserRole === 'admin');

$errors = [];
$review = [];

try {
    $categories = findAll($pdo, 'categories');
    $users      = findAll($pdo, 'users');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // If admin, can optionally assign author; if reviewer, author is strictly themselves
        $assignedUserId = $isAdmin ? (int)($_POST['user_id'] ?? $currentUserId) : $currentUserId;

        $review = [
            'title'            => trim($_POST['title'] ?? ''),
            'category_id'      => (int)($_POST['category_id'] ?? 0),
            'user_id'          => $assignedUserId,
            'rating'           => (int)($_POST['rating'] ?? 0),
            'review_text'      => trim($_POST['review_text'] ?? ''),
            'status'           => $isAdmin ? 'approved' : 'pending',
            'rejection_reason' => null
        ];

        // Validation
        if (empty($review['title'])) {
            $errors[] = "Game Title cannot be empty.";
        }
        if ($review['category_id'] <= 0) {
            $errors[] = "Please select a valid game category.";
        }
        if ($review['rating'] < 1 || $review['rating'] > 10) {
            $errors[] = "Rating score must be between 1 and 10.";
        }
        if (empty($review['review_text'])) {
            $errors[] = "Review critique text cannot be empty.";
        }

        // Image file upload handling
        $imageName = 'default_game.jpg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $targetDir = __DIR__ . '/images';
                $imageName = handleImageUpload($_FILES['image'], $targetDir);
            } catch (Exception $ex) {
                $errors[] = "Image upload failed: " . $ex->getMessage();
            }
        }
        $review['image'] = $imageName;

        // Persist to database
        if (empty($errors)) {
            $newId = insert($pdo, 'reviews', $review);

            if ($isAdmin) {
                $_SESSION['flash'] = "Published! Review for '" . $review['title'] . "' has been published live to Game Reviews Hub.";
                header('Location: index.php');
            } else {
                $_SESSION['flash'] = "Submitted! Your review for '" . $review['title'] . "' is now 'Pending Approval'. An administrator will inspect and approve it before publication.";
                header('Location: index.php?view=my_posts');
            }
            exit();
        }
    }

    $title = $isAdmin ? "Publish New Game Review" : "Submit Review for Moderation";
    $formTitle = $isAdmin ? "Publish a Game Review" : "Submit a Game Review for Moderation";

    ob_start();
    include __DIR__ . '/../templates/reviewform.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = "An Error Occurred";
    $output = "<h2>Database Query Error:</h2><p>" . e($e->getMessage()) . "</p>";
}

include __DIR__ . '/../templates/layout.html.php';

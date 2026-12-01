<?php
/**
 * editreview.php
 * --------------
 * Controller for updating an existing game review.
 * Strictly Enforced: ONLY Administrator can edit reviews!
 * Reviewers/Members are not permitted to edit content.
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start();

// Strict Access Control: Admin only
if (empty($_SESSION['user_id'])) {
    $_SESSION['errorMessage'] = "Authentication Required: Please sign in as an Administrator to edit reviews.";
    header('Location: login.php');
    exit();
}

$currentUserRole = $_SESSION['role'] ?? 'reviewer';
if ($currentUserRole !== 'admin') {
    $_SESSION['errorMessage'] = "Access Denied: Only Administrators possess the authority to edit reviews.";
    header('Location: index.php');
    exit();
}

$currentUserId = (int)$_SESSION['user_id'];
$isAdmin = true;

$errors = [];

try {
    $categories = findAll($pdo, 'categories');
    $users      = findAll($pdo, 'users');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)($_POST['id'] ?? 0);
        $review = findById($pdo, 'reviews', 'id', $id);

        if (!$review) {
            $_SESSION['errorMessage'] = "Requested review not found.";
            header('Location: manage.php');
            exit();
        }

        $existingImage  = $_POST['existing_image'] ?? 'default_game.jpg';
        $assignedUserId = (int)($_POST['user_id'] ?? $review['user_id']);
        $status         = $_POST['status'] ?? $review['status'];

        $updatedReview = [
            'id'          => $id,
            'title'       => trim($_POST['title'] ?? ''),
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'user_id'     => $assignedUserId,
            'rating'      => (int)($_POST['rating'] ?? 0),
            'review_text' => trim($_POST['review_text'] ?? ''),
            'status'      => $status,
            'image'       => $existingImage,
        ];

        // Validation
        if (empty($updatedReview['title'])) {
            $errors[] = "Game Title cannot be empty.";
        }
        if ($updatedReview['category_id'] <= 0) {
            $errors[] = "Please select a valid game category.";
        }
        if ($updatedReview['rating'] < 1 || $updatedReview['rating'] > 10) {
            $errors[] = "Rating score must be between 1 and 10.";
        }
        if (empty($updatedReview['review_text'])) {
            $errors[] = "Review critique text cannot be empty.";
        }

        // File upload replacement
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $targetDir = __DIR__ . '/images';
                $updatedReview['image'] = handleImageUpload($_FILES['image'], $targetDir, $existingImage);
            } catch (Exception $ex) {
                $errors[] = "Image upload failed: " . $ex->getMessage();
            }
        }

        if (empty($errors)) {
            update($pdo, 'reviews', 'id', $updatedReview);
            $_SESSION['flash'] = "Review for '" . $updatedReview['title'] . "' has been updated successfully!";
            header('Location: manage.php');
            exit();
        }
    } else {
        $id = (int)($_GET['id'] ?? 0);
        $review = findById($pdo, 'reviews', 'id', $id);

        if (!$review) {
            $_SESSION['errorMessage'] = "Requested review not found.";
            header('Location: manage.php');
            exit();
        }
    }

    $title = "Edit Review: " . e($review['title']);
    $formTitle = "Edit Game Review";

    ob_start();
    include __DIR__ . '/../templates/reviewform.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = "An Error Occurred";
    $output = "<h2>Database Query Error:</h2><p>" . e($e->getMessage()) . "</p>";
}

include __DIR__ . '/../templates/layout.html.php';

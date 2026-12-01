<?php
/**
 * deletereview.php
 * ----------------
 * Strictly Enforced: ONLY Administrator can delete reviews!
 * Reviewers/Members are strictly forbidden from deleting content.
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';

session_start();

// 1. Authentication check
if (empty($_SESSION['user_id'])) {
    $_SESSION['errorMessage'] = "Authentication Required: Please sign in to access administration controls.";
    header('Location: login.php');
    exit();
}

$currentUserRole = $_SESSION['role'] ?? 'reviewer';

// 2. ONLY Administrator can delete
if ($currentUserRole !== 'admin') {
    $_SESSION['errorMessage'] = "Access Denied: Only Administrators possess the authority to delete reviews.";
    header('Location: index.php');
    exit();
}

$returnUrl = 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if (isset($_POST['return_to']) && $_POST['return_to'] === 'manage') {
        $returnUrl = 'manage.php';
    }

    if ($id > 0) {
        try {
            $review = findById($pdo, 'reviews', 'id', $id);
            if ($review) {
                delete($pdo, 'reviews', 'id', $id);

                if (!empty($review['image']) && $review['image'] !== 'default_game.jpg') {
                    $imagePath = __DIR__ . '/images/' . $review['image'];
                    if (file_exists($imagePath)) {
                        @unlink($imagePath);
                    }
                }

                $_SESSION['flash'] = "Admin Action: The review '" . $review['title'] . "' has been permanently deleted.";
            }
        } catch (PDOException $e) {
            $_SESSION['errorMessage'] = "Failed to delete review: " . $e->getMessage();
        }
    }
}

header("Location: $returnUrl");
exit();

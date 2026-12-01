<?php
/**
 * viewreview.php
 * --------------
 * Controller for displaying full review critique.
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $review = getReviewByIdWithJoins($pdo, $id);

    if (!$review) {
        $title = "Review Not Found";
        $output = "<h2>404 - Review Not Found</h2><p>The requested game review does not exist. <a href='index.php'>Return to homepage</a>.</p>";
    } else {
        $title = $review['title'] . " - Review";

        ob_start();
        include __DIR__ . '/../templates/viewreview.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = "Database Error";
    $output = "<h2>Error</h2><p>" . e($e->getMessage()) . "</p>";
}

include __DIR__ . '/../templates/layout.html.php';

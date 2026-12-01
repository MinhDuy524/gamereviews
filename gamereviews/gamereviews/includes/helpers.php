<?php
/**
 * helpers.php
 * -----------
 * Helper functions for input sanitation, XSS prevention, star rendering, 
 * moderation badge rendering, and file upload.
 * English UI - Conforming to University Coursework Standard.
 */

/**
 * Sanitize output to prevent Cross-Site Scripting (XSS).
 * 
 * @param string|null $string
 * @return string
 */
function e(?string $string): string {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Render visual star badge from integer rating (1-10).
 * Uses HTML entities &#9733; (filled) and &#9734; (empty) for bulletproof encoding.
 * 
 * @param int $rating
 * @return string
 */
function renderStars(int $rating): string {
    $rating = max(1, min(10, $rating));
    $fullStars = (int)round($rating / 2);
    $starIcons = str_repeat('&#9733;', $fullStars) . str_repeat('&#9734;', 5 - $fullStars);
    return '<span class="rating-badge" aria-label="' . $rating . ' out of 10">' . $rating . '/10 <span class="stars-gold">' . $starIcons . '</span></span>';
}

/**
 * Render a styled HTML badge for review moderation status.
 *
 * @param string $status ('pending', 'approved', 'rejected')
 * @param string|null $reason Optional rejection reason
 * @return string
 */
function renderStatusBadge(string $status, ?string $reason = null): string {
    switch ($status) {
        case 'pending':
            return '<span class="badge-status status-pending" title="Review is awaiting administrator approval">&#9203; Pending Approval</span>';
        case 'rejected':
            $title = $reason ? ' title="Rejection reason: ' . htmlspecialchars($reason, ENT_QUOTES) . '"' : '';
            return '<span class="badge-status status-rejected"' . $title . '>&#10060; Rejected</span>';
        case 'approved':
        default:
            return '<span class="badge-status status-approved" title="Review is approved and published live">&#9989; Approved</span>';
    }
}

/**
 * Handle image file upload safely.
 * 
 * @param array $file $_FILES['image']
 * @param string $targetDir Absolute or relative path to images directory
 * @param string|null $oldImage Existing image file name to preserve or delete
 * @return string Resulting image file name to store in DB
 * @throws Exception on invalid file upload
 */
function handleImageUpload(array $file, string $targetDir, ?string $oldImage = null): string {
    // If no new file uploaded, keep old image or default
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $oldImage ?: 'default_game.jpg';
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload error code: " . $file['error']);
    }

    // Validate file size (max 3MB)
    $maxSize = 3 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        throw new Exception("Uploaded file exceeds 3MB size limit.");
    }

    // Verify MIME type via finfo
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedMimeTypes, true)) {
        throw new Exception("Invalid image format. Allowed formats: JPG, PNG, WEBP, GIF.");
    }

    // Generate unique file name to avoid collisions
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = 'game_' . uniqid('', true) . '.' . strtolower($extension);
    $targetPath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new Exception("Failed to move uploaded file to target directory.");
    }

    return $newFileName;
}

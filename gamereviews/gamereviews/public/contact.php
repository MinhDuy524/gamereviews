<?php
/**
 * contact.php
 * -----------
 * Contact form controller allowing users/reviewers to message the platform administrator.
 * Mandated coursework requirement: "Provide a contact form for students to send an email message to a system administrator."
 * Features:
 * - Automatically pre-fills student's username and email if authenticated.
 * - Validates input fields and message length.
 * - Persists message to database (contact_messages table) for administrator review.
 * - Displays official confirmation ticket to the user.
 */

require_once __DIR__ . '/../includes/DatabaseConnection.php';
require_once __DIR__ . '/../includes/DatabaseFunctions.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];
$contact = [
    'name'    => '',
    'email'   => '',
    'subject' => '',
    'message' => ''
];

// Pre-fill student info if logged in
if (!empty($_SESSION['user_id'])) {
    $contact['name'] = $_SESSION['username'] ?? '';
    try {
        $u = findById($pdo, 'users', 'id', (int)$_SESSION['user_id']);
        if ($u) {
            $contact['email'] = $u['email'];
        }
    } catch (Exception $e) {
        // Fallback gracefully
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact = [
        'name'    => trim($_POST['name'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
        'subject' => trim($_POST['subject'] ?? ''),
        'message' => trim($_POST['message'] ?? '')
    ];

    if (empty($contact['name'])) {
        $errors[] = "Please provide your full name.";
    }
    if (empty($contact['email']) || !filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please provide a valid email address.";
    }
    if (empty($contact['subject'])) {
        $errors[] = "Please provide a subject for your inquiry.";
    }
    if (empty($contact['message']) || strlen($contact['message']) < 10) {
        $errors[] = "Message content must be at least 10 characters long.";
    }

    if (empty($errors)) {
        try {
            $ticketId = insert($pdo, 'contact_messages', [
                'name'    => $contact['name'],
                'email'   => $contact['email'],
                'subject' => $contact['subject'],
                'message' => $contact['message'],
                'status'  => 'unread'
            ]);

            $title = "Message Dispatched - Ticket #" . $ticketId;
            ob_start();
            include __DIR__ . '/../templates/contactsuccess.html.php';
            $output = ob_get_clean();
            include __DIR__ . '/../templates/layout.html.php';
            exit();

        } catch (PDOException $e) {
            $errors[] = "Failed to dispatch message to administrator: " . $e->getMessage();
        }
    }
}

$title = "Contact Platform Administrator";

ob_start();
include __DIR__ . '/../templates/contact.html.php';
$output = ob_get_clean();

include __DIR__ . '/../templates/layout.html.php';

<?php
/**
 * actions.php
 * Handles POST requests from the dashboard: uploading a new image for a slot,
 * or deleting the current image for a slot. Redirects back to index.php with
 * a status message in the query string.
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!csrf_verify($token)) {
    header('Location: index.php?status=error&msg=' . urlencode('Your session expired. Please try again.'));
    exit;
}

$action = $_POST['action'] ?? '';
$slot = $_POST['slot'] ?? '';

if ($action === 'upload') {
    if (!isset($_FILES['image'])) {
        header('Location: index.php?status=error&msg=' . urlencode('No file received.'));
        exit;
    }
    $result = handle_upload($slot, $_FILES['image']);
    if ($result['ok']) {
        header('Location: index.php?status=success&msg=' . urlencode('Image updated successfully.') . '#slot-' . urlencode($slot));
    } else {
        header('Location: index.php?status=error&msg=' . urlencode($result['error']) . '#slot-' . urlencode($slot));
    }
    exit;
}

if ($action === 'delete') {
    $result = handle_delete($slot);
    if ($result['ok']) {
        header('Location: index.php?status=success&msg=' . urlencode('Image removed.') . '#slot-' . urlencode($slot));
    } else {
        header('Location: index.php?status=error&msg=' . urlencode($result['error']) . '#slot-' . urlencode($slot));
    }
    exit;
}

header('Location: index.php');
exit;

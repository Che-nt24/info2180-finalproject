<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_post();
require_login();

$contactId = filter_var($_POST['contact_id'] ?? null, FILTER_VALIDATE_INT);
$comment   = clean_input('comment');

$errors = [];
if ($comment === '') {
    $errors['comment'] = 'The note cannot be empty.';
} elseif (mb_strlen($comment) > 5000) {
    $errors['comment'] = 'The note is too long (5000 characters max).';
}

$stmt = db()->prepare('SELECT 1 FROM contacts WHERE id = ?');
$stmt->execute([$contactId ?: 0]);
if (!$stmt->fetch()) {
    json_response(['success' => false, 'message' => 'Contact not found.'], 404);
}

if ($errors) {
    json_response(['success' => false, 'message' => 'Please fix the errors below.', 'errors' => $errors], 422);
}

$timestamp = now();
$pdo = db();
$pdo->beginTransaction();

$stmt = $pdo->prepare('INSERT INTO notes (contact_id, comment, created_by, created_at) VALUES (?, ?, ?, ?)');
$stmt->execute([$contactId, $comment, current_user()['id'], $timestamp]);

// Adding a note also counts as updating the contact
$stmt = $pdo->prepare('UPDATE contacts SET updated_at = ? WHERE id = ?');
$stmt->execute([$timestamp, $contactId]);

$pdo->commit();

json_response(['success' => true, 'message' => 'Note added.']);

<?php
/* "Assign to me" button on the contact page */
require_once __DIR__ . '/../includes/bootstrap.php';
require_post();
require_login();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

$stmt = db()->prepare('SELECT 1 FROM contacts WHERE id = ?');
$stmt->execute([$id ?: 0]);
if (!$stmt->fetch()) {
    json_response(['success' => false, 'message' => 'Contact not found.'], 404);
}

$stmt = db()->prepare('UPDATE contacts SET assigned_to = ?, updated_at = ? WHERE id = ?');
$stmt->execute([current_user()['id'], now(), $id]);

json_response(['success' => true, 'message' => 'Contact assigned to you.']);

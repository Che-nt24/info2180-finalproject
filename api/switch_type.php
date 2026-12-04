<?php
/* "Switch to Sales Lead / Support" button on the contact page */
require_once __DIR__ . '/../includes/bootstrap.php';
require_post();
require_login();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

$stmt = db()->prepare('SELECT type FROM contacts WHERE id = ?');
$stmt->execute([$id ?: 0]);
$contact = $stmt->fetch();

if (!$contact) {
    json_response(['success' => false, 'message' => 'Contact not found.'], 404);
}

$newType = $contact['type'] === 'Sales Lead' ? 'Support' : 'Sales Lead';

$stmt = db()->prepare('UPDATE contacts SET type = ?, updated_at = ? WHERE id = ?');
$stmt->execute([$newType, now(), $id]);

json_response(['success' => true, 'message' => "Contact switched to $newType.", 'type' => $newType]);

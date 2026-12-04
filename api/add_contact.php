<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_post();
require_login();

$title      = clean_input('title');
$firstname  = clean_input('firstname');
$lastname   = clean_input('lastname');
$email      = strtolower(clean_input('email'));
$telephone  = clean_input('telephone');
$company    = clean_input('company');
$type       = clean_input('type');
$assignedTo = filter_var($_POST['assigned_to'] ?? null, FILTER_VALIDATE_INT);

$errors = [];

if (!in_array($title, TITLES, true)) {
    $errors['title'] = 'Choose a title.';
}
if (!valid_name($firstname)) {
    $errors['firstname'] = 'Enter a valid first name (letters only).';
}
if (!valid_name($lastname)) {
    $errors['lastname'] = 'Enter a valid last name (letters only).';
}
if (!valid_email($email)) {
    $errors['email'] = 'Enter a valid email address.';
}
if (!preg_match(PHONE_REGEX, $telephone)) {
    $errors['telephone'] = 'Enter a valid telephone number, e.g. 876-999-9999.';
}
if ($company === '' || mb_strlen($company) > 128) {
    $errors['company'] = 'Enter the company name.';
}
if (!in_array($type, CONTACT_TYPES, true)) {
    $errors['type'] = 'Choose Sales Lead or Support.';
}

// The assigned user must actually exist
$stmt = db()->prepare('SELECT 1 FROM users WHERE id = ?');
$stmt->execute([$assignedTo ?: 0]);
if (!$stmt->fetch()) {
    $errors['assigned_to'] = 'Choose a user to assign this contact to.';
}

if ($errors) {
    json_response(['success' => false, 'message' => 'Please fix the errors below.', 'errors' => $errors], 422);
}

$timestamp = now();
$stmt = db()->prepare(
    'INSERT INTO contacts
        (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $title, $firstname, $lastname, $email, $telephone, $company, $type,
    $assignedTo, current_user()['id'], $timestamp, $timestamp,
]);

json_response(['success' => true, 'message' => "$title. $firstname $lastname was added successfully."]);

<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_post();
require_admin();

$firstname = clean_input('firstname');
$lastname  = clean_input('lastname');
$email     = strtolower(clean_input('email'));
$password  = (string) ($_POST['password'] ?? '');   // not stripped - it gets hashed, never displayed
$role      = clean_input('role');

$errors = [];

if (!valid_name($firstname)) {
    $errors['firstname'] = 'Enter a valid first name (letters only).';
}
if (!valid_name($lastname)) {
    $errors['lastname'] = 'Enter a valid last name (letters only).';
}
if (!valid_email($email)) {
    $errors['email'] = 'Enter a valid email address.';
}
if (!preg_match(PASSWORD_REGEX, $password)) {
    $errors['password'] = 'Password must be at least 8 characters and include a number, a lowercase letter and a capital letter.';
}
if (!in_array($role, ROLES, true)) {
    $errors['role'] = 'Choose Admin or Member.';
}

if (!isset($errors['email'])) {
    $stmt = db()->prepare('SELECT 1 FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors['email'] = 'A user with that email already exists.';
    }
}

if ($errors) {
    json_response(['success' => false, 'message' => 'Please fix the errors below.', 'errors' => $errors], 422);
}

$stmt = db()->prepare(
    'INSERT INTO users (firstname, lastname, password, email, role, created_at) VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$firstname, $lastname, password_hash($password, PASSWORD_DEFAULT), $email, $role, now()]);

json_response(['success' => true, 'message' => "User $firstname $lastname was added successfully."]);

<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_post();

$email    = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');

$errors = [];
if (!valid_email($email)) {
    $errors['email'] = 'Enter a valid email address.';
}
if ($password === '') {
    $errors['password'] = 'Enter your password.';
}
if ($errors) {
    json_response(['success' => false, 'message' => 'Please fix the errors below.', 'errors' => $errors], 422);
}

$stmt = db()->prepare('SELECT id, firstname, lastname, email, password, role FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    json_response(['success' => false, 'message' => 'Incorrect email or password.'], 401);
}

// New session id on login (prevents session fixation)
session_regenerate_id(true);
unset($user['password']);
$_SESSION['user'] = $user;

json_response(['success' => true, 'message' => 'Welcome back, ' . $user['firstname'] . '!']);

<?php

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in()
{
    return isset($_SESSION['user']);
}

function is_admin()
{
    return is_logged_in() && $_SESSION['user']['role'] === 'Admin';
}

// 401 tells app.js to show the login screen
function require_login()
{
    if (!is_logged_in()) {
        json_response(['success' => false, 'message' => 'Please log in.'], 401);
    }
}

function require_admin()
{
    require_login();
    if (!is_admin()) {
        json_response(['success' => false, 'message' => 'Only an Admin can do that.'], 403);
    }
}

// same thing but for the html pages
function require_admin_view()
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        echo '<div class="alert alert-error">Only an Admin can view this page.</div>';
        exit;
    }
}

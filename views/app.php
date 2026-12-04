<?php
/*
 * Shows the login form if nobody is logged in,
 * otherwise the sidebar layout with an empty <main id="content">
 * that app.js fills in with the current page.
 */
require_once __DIR__ . '/../includes/bootstrap.php';

if (!is_logged_in()) {
    require __DIR__ . '/login.php';
    return;
}
?>
<div class="layout">
    <nav class="sidebar">
        <a href="#dashboard" data-nav="dashboard">&#8962; Home</a>
        <a href="#new-contact" data-nav="new-contact">&#43; New Contact</a>
        <?php if (is_admin()): ?>
            <a href="#users" data-nav="users">&#128101; Users</a>
        <?php endif; ?>
        <hr>
        <a href="#" data-action="logout">&#10140; Logout</a>
        <p class="sidebar-user">Signed in as<br><strong><?= e(full_name(current_user()['firstname'], current_user()['lastname'])) ?></strong></p>
    </nav>

    <main id="content">
        <p class="loading">Loading&hellip;</p>
    </main>
</div>

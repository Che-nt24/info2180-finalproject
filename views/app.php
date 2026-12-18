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
        <a href="#dashboard" data-nav="dashboard">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 10.5L12 3l9 7.5" />
                <path d="M5 9.5V20a1 1 0 0 0 1 1h4.5v-6h3v6H18a1 1 0 0 0 1-1V9.5" />
            </svg>
            <span>Home</span>
        </a>
        <a href="#new-contact" data-nav="new-contact">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <circle cx="12" cy="9.5" r="3" />
                <path d="M6.8 18.2a6.5 6.5 0 0 1 10.4 0" />
            </svg>
            <span>New Contact</span>
        </a>
        <?php if (is_admin()): ?>
            <a href="#users" data-nav="users">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20" />
                    <circle cx="10" cy="8.5" r="3.2" />
                    <path d="M20.5 20v-1.5a3.5 3.5 0 0 0-2.6-3.4" />
                    <path d="M15.8 5.6a3.2 3.2 0 0 1 0 5.9" />
                </svg>
                <span>Users</span>
            </a>
        <?php endif; ?>
        <hr>
        <a href="#" data-action="logout">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10 17l-5-5 5-5" />
                <path d="M5 12h10" />
                <path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4" />
            </svg>
            <span>Logout</span>
        </a>
    </nav>

    <main id="content">
        <p class="loading">Loading&hellip;</p>
    </main>
</div>

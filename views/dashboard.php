<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
?>
<div class="page-header">
    <h1>Dashboard</h1>
    <a href="#new-contact" class="btn btn-primary btn-with-icon">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M12 5v14M5 12h14" />
        </svg>
        <span>Add Contact</span>
    </a>
</div>

<div class="card dashboard-card">
    <div class="filters">
        <span class="filters-label">
            <svg class="filter-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M3 5a1 1 0 0 1 1-1h16a1 1 0 0 1 .8 1.6L14 14.5V20a1 1 0 0 1-1.45.9l-2-1A1 1 0 0 1 10 19v-4.5L3.2 5.6A1 1 0 0 1 3 5z" />
            </svg>
            Filter By:
        </span>
        <button type="button" class="filter active" data-filter="all">All</button>
        <button type="button" class="filter" data-filter="sales">Sales Leads</button>
        <button type="button" class="filter" data-filter="support">Support</button>
        <button type="button" class="filter" data-filter="mine">Assigned to me</button>
    </div>

    <!-- Re-loaded with AJAX when a filter is clicked -->
    <div id="contacts-table">
        <?php require __DIR__ . '/contacts_table.php'; ?>
    </div>
</div>

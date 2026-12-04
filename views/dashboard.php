<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
?>
<div class="page-header">
    <h1>Dashboard</h1>
    <a href="#new-contact" class="btn btn-primary">+ Add Contact</a>
</div>

<div class="card">
    <div class="filters">
        <span class="filters-label">&#9660; Filter By:</span>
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

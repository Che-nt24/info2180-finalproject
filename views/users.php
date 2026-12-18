<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin_view();

$users = db()->query('SELECT firstname, lastname, email, role, created_at FROM users ORDER BY created_at DESC, id DESC')->fetchAll();
?>
<div class="page-header">
    <h1>Users</h1>
    <a href="#new-user" class="btn btn-primary">+ Add User</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="strong"><?= e(full_name($u['firstname'], $u['lastname'])) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['role']) ?></td>
                        <td><?= e(format_datetime($u['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

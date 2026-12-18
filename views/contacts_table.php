<?php
/*
 * The contacts table on the dashboard.
 * ?filter=all | sales | support | mine
 */
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$filter = $_GET['filter'] ?? 'all';
$sql    = 'SELECT id, title, firstname, lastname, email, company, type FROM contacts';
$params = [];

switch ($filter) {
    case 'sales':
        $sql .= ' WHERE type = ?';
        $params[] = 'Sales Lead';
        break;
    case 'support':
        $sql .= ' WHERE type = ?';
        $params[] = 'Support';
        break;
    case 'mine':
        $sql .= ' WHERE assigned_to = ?';
        $params[] = current_user()['id'];
        break;
}
$sql .= ' ORDER BY created_at DESC, id DESC';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll();
?>
<?php if (!$contacts): ?>
    <p class="empty">No contacts found.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Company</th>
                    <th class="col-type">Type</th>
                    <th class="col-view"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $c): ?>
                    <tr>
                        <td class="strong">
                            <a href="#contact/<?= (int) $c['id'] ?>"><?= e($c['title'] . '. ' . full_name($c['firstname'], $c['lastname'])) ?></a>
                        </td>
                        <td><?= e($c['email']) ?></td>
                        <td><?= e($c['company']) ?></td>
                        <td class="col-type">
                            <span class="badge <?= $c['type'] === 'Sales Lead' ? 'badge-sales' : 'badge-support' ?>">
                                <?= e($c['type']) ?>
                            </span>
                        </td>
                        <td class="col-view"><a href="#contact/<?= (int) $c['id'] ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

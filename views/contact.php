<?php
/*
 * Full contact details + notes.  ?id=<contact id>
 */
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

$stmt = db()->prepare(
    'SELECT c.*,
            cb.firstname AS creator_first,  cb.lastname AS creator_last,
            au.firstname AS assignee_first, au.lastname AS assignee_last
       FROM contacts c
  LEFT JOIN users cb ON cb.id = c.created_by
  LEFT JOIN users au ON au.id = c.assigned_to
      WHERE c.id = ?'
);
$stmt->execute([$id]);
$contact = $stmt->fetch();

if (!$contact) {
    http_response_code(404);
    echo '<div class="alert alert-error">Contact not found. <a href="#dashboard">Back to Dashboard</a></div>';
    return;
}

$stmt = db()->prepare(
    'SELECT n.comment, n.created_at, u.firstname, u.lastname
       FROM notes n
  LEFT JOIN users u ON u.id = n.created_by
      WHERE n.contact_id = ?
   ORDER BY n.created_at ASC, n.id ASC'
);
$stmt->execute([$contact['id']]);
$notes = $stmt->fetchAll();

$isMine     = (int) $contact['assigned_to'] === (int) current_user()['id'];
$switchTo   = $contact['type'] === 'Sales Lead' ? 'Support' : 'Sales Lead';
?>
<div class="page-header contact-header">
    <div class="contact-title">
        <div class="avatar">&#128100;</div>
        <div>
            <h1><?= e($contact['title'] . '. ' . full_name($contact['firstname'], $contact['lastname'])) ?></h1>
            <p class="meta">Created on <?= e(format_date($contact['created_at'])) ?> by <?= e(full_name($contact['creator_first'], $contact['creator_last'])) ?></p>
            <p class="meta">Updated on <?= e(format_date($contact['updated_at'])) ?></p>
        </div>
    </div>
    <div class="actions">
        <button type="button" class="btn btn-green" data-action="assign" data-id="<?= (int) $contact['id'] ?>" <?= $isMine ? 'disabled' : '' ?>>
            &#9995; <?= $isMine ? 'Assigned to you' : 'Assign to me' ?>
        </button>
        <button type="button" class="btn btn-yellow" data-action="switch-type" data-id="<?= (int) $contact['id'] ?>">
            &#8644; Switch to <?= e($switchTo) ?>
        </button>
    </div>
</div>

<div class="action-feedback" hidden></div>

<div class="card details">
    <div><span class="label">Email</span><?= e($contact['email']) ?></div>
    <div><span class="label">Telephone</span><?= e($contact['telephone']) ?></div>
    <div><span class="label">Company</span><?= e($contact['company']) ?></div>
    <div><span class="label">Assigned To</span><?= e(full_name($contact['assignee_first'], $contact['assignee_last'])) ?: '&mdash;' ?></div>
</div>

<div class="card notes">
    <h2 class="notes-title">&#9998; Notes</h2>

    <div class="notes-list">
        <?php if (!$notes): ?>
            <p class="empty">No notes yet.</p>
        <?php endif; ?>
        <?php foreach ($notes as $n): ?>
            <div class="note">
                <p class="note-author"><?= e(full_name($n['firstname'], $n['lastname'])) ?></p>
                <p class="note-body"><?= nl2br(e($n['comment'])) ?></p>
                <p class="note-date"><?= e(format_note_date($n['created_at'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <form class="note-form" data-api="api/add_note.php" data-on-success="reload" novalidate>
        <div class="form-alert" hidden></div>
        <input type="hidden" name="contact_id" value="<?= (int) $contact['id'] ?>">
        <label for="note-comment">Add a note about <?= e($contact['firstname']) ?></label>
        <textarea id="note-comment" name="comment" rows="4" placeholder="Enter details here" required></textarea>
        <small class="field-error" data-error-for="comment"></small>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add Note</button>
        </div>
    </form>
</div>

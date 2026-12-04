<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$users = db()->query('SELECT id, firstname, lastname FROM users ORDER BY firstname, lastname')->fetchAll();
?>
<div class="page-header">
    <h1>New Contact</h1>
</div>

<div class="card">
    <form data-api="api/add_contact.php" novalidate>
        <div class="form-alert" hidden></div>

        <div class="form-row">
            <label class="field field-small">Title
                <select name="title">
                    <?php foreach (TITLES as $t): ?>
                        <option value="<?= e($t) ?>"><?= e($t) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error" data-error-for="title"></small>
            </label>
        </div>

        <div class="form-row">
            <label class="field">First Name
                <input type="text" name="firstname" placeholder="Jane" required>
                <small class="field-error" data-error-for="firstname"></small>
            </label>
            <label class="field">Last Name
                <input type="text" name="lastname" placeholder="Doe" required>
                <small class="field-error" data-error-for="lastname"></small>
            </label>
        </div>

        <div class="form-row">
            <label class="field">Email
                <input type="email" name="email" placeholder="something@example.com" required>
                <small class="field-error" data-error-for="email"></small>
            </label>
            <label class="field">Telephone
                <input type="tel" name="telephone" placeholder="876-999-9999" required>
                <small class="field-error" data-error-for="telephone"></small>
            </label>
        </div>

        <div class="form-row">
            <label class="field">Company
                <input type="text" name="company" required>
                <small class="field-error" data-error-for="company"></small>
            </label>
            <label class="field">Type
                <select name="type">
                    <?php foreach (CONTACT_TYPES as $type): ?>
                        <option value="<?= e($type) ?>"><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error" data-error-for="type"></small>
            </label>
        </div>

        <div class="form-row">
            <label class="field">Assigned To
                <select name="assigned_to">
                    <?php foreach ($users as $u): ?>
                        <option value="<?= (int) $u['id'] ?>"><?= e(full_name($u['firstname'], $u['lastname'])) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error" data-error-for="assigned_to"></small>
            </label>
            <div class="field"></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>

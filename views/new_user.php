<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin_view();
?>
<div class="page-header">
    <h1>New User</h1>
</div>

<div class="card">
    <form data-api="api/add_user.php" novalidate>
        <div class="form-alert" hidden></div>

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
            <label class="field">Password
                <input type="password" name="password" autocomplete="new-password" required>
                <small class="hint">At least 8 characters, with a number, a lowercase letter and a capital letter.</small>
                <small class="field-error" data-error-for="password"></small>
            </label>
        </div>

        <div class="form-row">
            <label class="field">Role
                <select name="role">
                    <option value="Member">Member</option>
                    <option value="Admin">Admin</option>
                </select>
                <small class="field-error" data-error-for="role"></small>
            </label>
            <div class="field"></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>

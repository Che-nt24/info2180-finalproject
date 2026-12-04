<div class="login-wrapper">
    <h1>Login</h1>

    <form class="login-form" data-api="api/login.php" data-on-success="app" novalidate>
        <div class="form-alert" hidden></div>

        <input type="email" name="email" placeholder="Email address" autocomplete="username" required>
        <small class="field-error" data-error-for="email"></small>

        <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
        <small class="field-error" data-error-for="password"></small>

        <button type="submit" class="btn btn-primary btn-block">&#128274; Login</button>
    </form>

    <footer class="login-footer">Copyright &copy; <?= date('Y') ?> Dolphin CRM</footer>
</div>

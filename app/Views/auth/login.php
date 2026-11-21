<section class="card narrow">
    <h1>Login</h1>
    <?php if (!empty($errors['login'])): ?>
        <div class="flash flash-error"><?= e($errors['login']) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('login')) ?>" data-validate="login" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            <span class="error-text" data-error-for="email"><?= e($errors['email'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <span class="error-text" data-error-for="password"><?= e($errors['password'] ?? '') ?></span>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
    <p class="form-note">No account yet? <a href="<?= e(url('register')) ?>">Register here</a>.</p>
</section>

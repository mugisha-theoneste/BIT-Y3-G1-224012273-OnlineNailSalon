<section class="card narrow">
    <h1>Create an account</h1>
    <form method="post" action="<?= e(url('register')) ?>" data-validate="register" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($old['username'] ?? '') ?>" required>
            <span class="error-text" data-error-for="username"><?= e($errors['username'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            <span class="error-text" data-error-for="email"><?= e($errors['email'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="phone">Phone (optional)</label>
            <input type="tel" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" placeholder="0788123456">
            <span class="error-text" data-error-for="phone"><?= e($errors['phone'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <small>At least 8 characters, with a letter and a number.</small>
            <span class="error-text" data-error-for="password"><?= e($errors['password'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="password_confirm">Confirm password</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
            <span class="error-text" data-error-for="password_confirm"><?= e($errors['password_confirm'] ?? '') ?></span>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>
    <p class="form-note">Already registered? <a href="<?= e(url('login')) ?>">Login</a>.</p>
</section>

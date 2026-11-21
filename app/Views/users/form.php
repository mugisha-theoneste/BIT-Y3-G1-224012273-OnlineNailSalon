<?php $editing = $id !== null; ?>
<section class="card narrow">
    <h1><?= $editing ? 'Edit user' : 'Add user' ?></h1>
    <form method="post" action="<?= e(url($editing ? 'user-update' : 'user-store')) ?>"
          data-validate="user" data-editing="<?= $editing ? '1' : '0' ?>" novalidate>
        <?= csrf_field() ?>
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= e((string)$id) ?>">
        <?php endif; ?>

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
            <label for="role">Role</label>
            <select id="role" name="role" <?= $isSelf ? 'disabled' : '' ?>>
                <option value="client" <?= ($old['role'] ?? 'client') === 'client' ? 'selected' : '' ?>>Client</option>
                <option value="admin"  <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
            <?php if ($isSelf): ?>
                <small>You cannot change your own role.</small>
            <?php endif; ?>
            <span class="error-text" data-error-for="role"><?= e($errors['role'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="password"><?= $editing ? 'New password (optional)' : 'Password' ?></label>
            <input type="password" id="password" name="password" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
            <small><?= $editing ? 'Leave empty to keep the current password. ' : '' ?>At least 8 characters, with a letter and a number.</small>
            <span class="error-text" data-error-for="password"><?= e($errors['password'] ?? '') ?></span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Save changes' : 'Create user' ?></button>
            <a class="btn btn-outline" href="<?= e(url('users')) ?>">Cancel</a>
        </div>
    </form>
</section>

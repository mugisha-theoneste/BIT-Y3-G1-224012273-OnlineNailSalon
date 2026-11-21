<?php $editing = $id !== null; ?>
<section class="card narrow">
    <h1><?= $editing ? 'Edit technician' : 'Add technician' ?></h1>
    <form method="post" action="<?= e(url($editing ? 'technician-update' : 'technician-store')) ?>" data-validate="technician" novalidate>
        <?= csrf_field() ?>
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= e((string)$id) ?>">
        <?php endif; ?>
        <div class="form-group">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name'] ?? '') ?>" required>
            <span class="error-text" data-error-for="full_name"><?= e($errors['full_name'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="phone">Phone (optional)</label>
            <input type="tel" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" placeholder="0788123456">
            <span class="error-text" data-error-for="phone"><?= e($errors['phone'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="specialization">Specialization (optional)</label>
            <input type="text" id="specialization" name="specialization" value="<?= e($old['specialization'] ?? '') ?>" placeholder="e.g. Gel and acrylic nails">
            <span class="error-text" data-error-for="specialization"><?= e($errors['specialization'] ?? '') ?></span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Save changes' : 'Add technician' ?></button>
            <a class="btn btn-outline" href="<?= e(url('technicians')) ?>">Cancel</a>
        </div>
    </form>
</section>

<?php $editing = $id !== null; ?>
<section class="card narrow">
    <h1><?= $editing ? 'Edit service' : 'Add service' ?></h1>
    <form method="post" action="<?= e(url($editing ? 'service-update' : 'service-store')) ?>" data-validate="service" novalidate>
        <?= csrf_field() ?>
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= e((string)$id) ?>">
        <?php endif; ?>
        <div class="form-group">
            <label for="name">Service name</label>
            <input type="text" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" required>
            <span class="error-text" data-error-for="name"><?= e($errors['name'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="price">Price (RWF)</label>
            <input type="number" id="price" name="price" min="0" step="0.01" value="<?= e((string)($old['price'] ?? '')) ?>" required>
            <span class="error-text" data-error-for="price"><?= e($errors['price'] ?? '') ?></span>
        </div>
        <div class="form-group">
            <label for="duration_minutes">Duration (minutes)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" min="5" max="480" step="1" value="<?= e((string)($old['duration_minutes'] ?? '')) ?>" required>
            <span class="error-text" data-error-for="duration_minutes"><?= e($errors['duration_minutes'] ?? '') ?></span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Save changes' : 'Add service' ?></button>
            <a class="btn btn-outline" href="<?= e(url('services')) ?>">Cancel</a>
        </div>
    </form>
</section>

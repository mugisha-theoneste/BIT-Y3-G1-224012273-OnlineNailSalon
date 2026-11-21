<div class="page-head">
    <div>
        <h1><?= e($u['username']) ?></h1>
        <p><span class="badge badge-<?= e($u['role']) ?>"><?= e(ucfirst($u['role'])) ?></span><?= $isSelf ? ' <small class="muted">(this is you)</small>' : '' ?></p>
    </div>
    <a class="btn btn-outline" href="<?= e(url('users')) ?>">&larr; Back to users</a>
</div>

<section class="card">
    <dl class="details">
        <dt>Email</dt>        <dd><?= e($u['email']) ?></dd>
        <dt>Phone</dt>        <dd><?= e($u['phone'] ?? '-') ?></dd>
        <dt>Role</dt>         <dd><?= e(ucfirst($u['role'])) ?></dd>
        <dt>Appointments</dt> <dd><?= e((string)$appointmentCount) ?></dd>
        <dt>Joined</dt>       <dd><?= e(format_datetime($u['created_at'])) ?></dd>
    </dl>
    <div class="form-actions">
        <a class="btn btn-primary" href="<?= e(url('user-form', ['id' => $u['user_id']])) ?>">Edit</a>
        <?php if (!$isSelf): ?>
            <form method="post" action="<?= e(url('user-delete')) ?>" class="inline-form"
                  data-confirm="Delete user <?= e($u['username']) ?>? This cannot be undone.">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e((string)$u['user_id']) ?>">
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        <?php endif; ?>
    </div>
</section>

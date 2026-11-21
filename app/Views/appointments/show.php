<div class="page-head">
    <div>
        <h1>Appointment #<?= e((string)$a['appointment_id']) ?></h1>
        <p><?= status_badge($a['status']) ?></p>
    </div>
    <a class="btn btn-outline" href="<?= e(url('appointments')) ?>">&larr; Back to list</a>
</div>

<section class="card">
    <dl class="details">
        <dt>Client</dt>            <dd><?= e($a['client_name']) ?></dd>
        <dt>Client phone</dt>      <dd><?= e($a['client_phone']) ?></dd>
        <dt>Service</dt>           <dd><?= e($a['service_name']) ?></dd>
        <dt>Price</dt>             <dd><?= e(money($a['price'])) ?></dd>
        <dt>Duration</dt>          <dd><?= e((string)$a['duration_minutes']) ?> minutes</dd>
        <dt>Technician</dt>        <dd><?= e($a['technician_name']) ?><?= $a['technician_phone'] ? ' (' . e($a['technician_phone']) . ')' : '' ?></dd>
        <dt>Date and time</dt>     <dd><?= e(format_datetime($a['appointment_time'])) ?>
                                       until <?= e(date('H:i', strtotime($a['appointment_time']) + (int)$a['duration_minutes'] * 60)) ?></dd>
        <dt>Booked by (account)</dt><dd><?= e($a['booked_by']) ?></dd>
        <dt>Booked on</dt>         <dd><?= e(format_datetime($a['created_at'])) ?></dd>
    </dl>

    <div class="form-actions">
        <?php if ($isAdmin): ?>
            <a class="btn btn-primary" href="<?= e(url('appointment-form', ['id' => $a['appointment_id']])) ?>">Edit</a>
        <?php endif; ?>
        <?php if ($canCancel): ?>
            <form method="post" action="<?= e(url('appointment-cancel')) ?>" class="inline-form"
                  data-confirm="Cancel this appointment?">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e((string)$a['appointment_id']) ?>">
                <button type="submit" class="btn btn-danger">Cancel appointment</button>
            </form>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
            <form method="post" action="<?= e(url('appointment-delete')) ?>" class="inline-form"
                  data-confirm="Permanently delete this appointment? This cannot be undone.">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e((string)$a['appointment_id']) ?>">
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php if ($isAdmin): ?>
<section class="card">
    <h2>Change status</h2>
    <form method="post" action="<?= e(url('appointment-status')) ?>" class="toolbar">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e((string)$a['appointment_id']) ?>">
        <input type="hidden" name="return" value="view">
        <select name="status" aria-label="New status">
            <?php foreach (Appointment::STATUSES as $st): ?>
                <option value="<?= e($st) ?>" <?= $a['status'] === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Update status</button>
    </form>
</section>
<?php endif; ?>

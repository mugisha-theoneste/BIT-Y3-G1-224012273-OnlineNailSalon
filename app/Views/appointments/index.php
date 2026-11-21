<div class="page-head">
    <div>
        <h1><?= $isAdmin ? 'Appointments' : 'My appointments' ?></h1>
        <p class="muted"><?= count($appointments) ?> appointment<?= count($appointments) === 1 ? '' : 's' ?> found</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('appointment-form')) ?>">+ <?= $isAdmin ? 'New appointment' : 'Book now' ?></a>
</div>

<form method="get" action="<?= e(BASE_PATH . '/index.php') ?>" class="toolbar">
    <input type="hidden" name="route" value="appointments">
    <?php if ($isAdmin): ?>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search client, service or technician">
    <?php endif; ?>
    <select name="status" aria-label="Filter by status">
        <option value="">All statuses</option>
        <?php foreach (Appointment::STATUSES as $st): ?>
            <option value="<?= e($st) ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="date" name="date" value="<?= e($filters['date']) ?>" aria-label="Filter by date">
    <button type="submit" class="btn btn-outline btn-sm">Filter</button>
    <?php if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['date'] !== ''): ?>
        <a class="btn btn-outline btn-sm" href="<?= e(url('appointments')) ?>">Clear</a>
    <?php endif; ?>
</form>

<section class="card">
    <?php if (!$appointments): ?>
        <p class="muted">No appointments found.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Client</th><th>Service</th><th>Technician</th><th>Date and time</th>
                        <th>Price</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?= e((string)$a['appointment_id']) ?></td>
                        <td><?= e($a['client_name']) ?><?= $isAdmin ? '<br><small class="muted">by ' . e($a['booked_by']) . '</small>' : '' ?></td>
                        <td><?= e($a['service_name']) ?></td>
                        <td><?= e($a['technician_name']) ?></td>
                        <td><?= e(format_datetime($a['appointment_time'])) ?></td>
                        <td><?= e(money($a['price'])) ?></td>
                        <td><?= status_badge($a['status']) ?></td>
                        <td class="actions">
                            <a class="btn btn-outline btn-sm" href="<?= e(url('appointment-view', ['id' => $a['appointment_id']])) ?>">View</a>

                            <?php if ($isAdmin): ?>
                                <a class="btn btn-outline btn-sm" href="<?= e(url('appointment-form', ['id' => $a['appointment_id']])) ?>">Edit</a>
                                <?php if ($a['status'] === 'pending' || $a['status'] === 'confirmed'): ?>
                                    <form method="post" action="<?= e(url('appointment-status')) ?>" class="inline-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e((string)$a['appointment_id']) ?>">
                                        <input type="hidden" name="status" value="<?= $a['status'] === 'pending' ? 'confirmed' : 'completed' ?>">
                                        <button type="submit" class="btn btn-primary btn-sm"><?= $a['status'] === 'pending' ? 'Confirm' : 'Complete' ?></button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if (Appointment::canCancel($a, $isAdmin)): ?>
                                <form method="post" action="<?= e(url('appointment-cancel')) ?>" class="inline-form"
                                      data-confirm="Cancel the <?= e($a['service_name']) ?> appointment for <?= e($a['client_name']) ?>?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e((string)$a['appointment_id']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                </form>
                            <?php endif; ?>

                            <?php if ($isAdmin): ?>
                                <form method="post" action="<?= e(url('appointment-delete')) ?>" class="inline-form"
                                      data-confirm="Permanently delete appointment #<?= e((string)$a['appointment_id']) ?> for <?= e($a['client_name']) ?>? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e((string)$a['appointment_id']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

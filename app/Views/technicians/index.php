<div class="page-head">
    <div>
        <h1>Technicians</h1>
        <p class="muted"><?= count($technicians) ?> technician<?= count($technicians) === 1 ? '' : 's' ?><?= $search !== '' ? ' matching "' . e($search) . '"' : '' ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('technician-form')) ?>">+ Add technician</a>
</div>

<form method="get" action="<?= e(BASE_PATH . '/index.php') ?>" class="toolbar">
    <input type="hidden" name="route" value="technicians">
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by name, phone or specialization">
    <button type="submit" class="btn btn-outline btn-sm">Search</button>
    <?php if ($search !== ''): ?>
        <a class="btn btn-outline btn-sm" href="<?= e(url('technicians')) ?>">Clear</a>
    <?php endif; ?>
</form>

<section class="card">
    <?php if (!$technicians): ?>
        <p class="muted">No technicians found.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Name</th><th>Phone</th><th>Specialization</th><th>Appointments</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($technicians as $t): ?>
                    <tr>
                        <td><?= e($t['full_name']) ?></td>
                        <td><?= e($t['phone'] ?? '-') ?></td>
                        <td><?= e($t['specialization'] ?? '-') ?></td>
                        <td><?= e((string)$t['appointment_count']) ?></td>
                        <td class="actions">
                            <a class="btn btn-outline btn-sm" href="<?= e(url('technician-form', ['id' => $t['tech_id']])) ?>">Edit</a>
                            <form method="post" action="<?= e(url('technician-delete')) ?>" class="inline-form"
                                  data-confirm="Delete technician <?= e($t['full_name']) ?>? This cannot be undone.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= e((string)$t['tech_id']) ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

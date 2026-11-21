<div class="page-head">
    <div>
        <h1>Services</h1>
        <p class="muted"><?= count($services) ?> service<?= count($services) === 1 ? '' : 's' ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('service-form')) ?>">+ Add service</a>
</div>

<section class="card">
    <?php if (!$services): ?>
        <p class="muted">No services yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Service</th><th>Price</th><th>Duration</th><th>Appointments</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($services as $s): ?>
                    <tr>
                        <td><?= e($s['name']) ?></td>
                        <td><?= e(money($s['price'])) ?></td>
                        <td><?= e((string)$s['duration_minutes']) ?> min</td>
                        <td><?= e((string)$s['appointment_count']) ?></td>
                        <td class="actions">
                            <a class="btn btn-outline btn-sm" href="<?= e(url('service-form', ['id' => $s['service_id']])) ?>">Edit</a>
                            <form method="post" action="<?= e(url('service-delete')) ?>" class="inline-form"
                                  data-confirm="Delete service <?= e($s['name']) ?>? This cannot be undone.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= e((string)$s['service_id']) ?>">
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

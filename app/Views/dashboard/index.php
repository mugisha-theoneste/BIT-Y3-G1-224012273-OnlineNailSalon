<h1>Dashboard</h1>
<p class="muted">
    <?= $isAdmin ? 'Salon overview' : 'Your bookings' ?> &middot; live data from the database
</p>

<div class="hero-actions left">
    <a class="btn btn-primary" href="<?= e(url('appointment-form')) ?>">+ <?= $isAdmin ? 'New appointment' : 'Book an appointment' ?></a>
    <a class="btn btn-outline" href="<?= e(url('appointments')) ?>"><?= $isAdmin ? 'Manage appointments' : 'My appointments' ?></a>
</div>

<div class="stat-grid">
    <div class="stat-card"><span class="stat-number"><?= e((string)$totalAppointments) ?></span><span class="stat-label">Total appointments</span></div>
    <div class="stat-card"><span class="stat-number"><?= e((string)$counts['pending']) ?></span><span class="stat-label">Pending</span></div>
    <div class="stat-card"><span class="stat-number"><?= e((string)$counts['confirmed']) ?></span><span class="stat-label">Confirmed</span></div>
    <div class="stat-card"><span class="stat-number"><?= e((string)$counts['completed']) ?></span><span class="stat-label">Completed</span></div>
    <?php if ($isAdmin): ?>
        <div class="stat-card"><span class="stat-number"><?= e((string)$totalTechnicians) ?></span><span class="stat-label">Technicians</span></div>
        <div class="stat-card"><span class="stat-number"><?= e((string)$totalServices) ?></span><span class="stat-label">Services</span></div>
        <div class="stat-card"><span class="stat-number"><?= e((string)$totalClients) ?></span><span class="stat-label">Clients</span></div>
    <?php endif; ?>
</div>

<section class="card">
    <h2>Recent appointments</h2>
    <?php if (!$recent): ?>
        <p class="muted">No appointments yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Client</th><th>Service</th><th>Technician</th><th>Date and time</th><th>Price</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($recent as $row): ?>
                    <tr>
                        <td><a href="<?= e(url('appointment-view', ['id' => $row['appointment_id']])) ?>"><?= e($row['client_name']) ?></a></td>
                        <td><?= e($row['service_name']) ?></td>
                        <td><?= e($row['technician_name']) ?></td>
                        <td><?= e(format_datetime($row['appointment_time'])) ?></td>
                        <td><?= e(money($row['price'])) ?></td>
                        <td><?= status_badge($row['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

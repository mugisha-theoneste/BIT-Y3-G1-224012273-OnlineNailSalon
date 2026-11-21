<?php $editing = $id !== null; ?>
<section class="card narrow wide">
    <h1><?= $editing ? 'Edit appointment #' . e((string)$id) : ($isAdmin ? 'New appointment' : 'Book an appointment') ?></h1>

    <?php if (!$services || !$technicians): ?>
        <div class="flash flash-error">Booking is not available yet: the salon has no <?= !$services ? 'services' : 'technicians' ?> set up.</div>
    <?php else: ?>
    <form method="post" id="appointmentForm" action="<?= e(url($editing ? 'appointment-update' : 'appointment-store')) ?>" data-validate="appointment" novalidate>
        <?= csrf_field() ?>
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= e((string)$id) ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="client_name">Client name</label>
            <input type="text" id="client_name" name="client_name" value="<?= e($old['client_name'] ?? '') ?>" required>
            <span class="error-text" data-error-for="client_name"><?= e($errors['client_name'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="client_phone">Client phone</label>
            <input type="tel" id="client_phone" name="client_phone" value="<?= e($old['client_phone'] ?? '') ?>" placeholder="0788123456" required>
            <span class="error-text" data-error-for="client_phone"><?= e($errors['client_phone'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="service_id">Service</label>
            <select id="service_id" name="service_id" required>
                <option value="">Choose a service</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?= e((string)$s['service_id']) ?>"
                            data-price="<?= e(money($s['price'])) ?>"
                            data-duration="<?= e((string)$s['duration_minutes']) ?>"
                            <?= (string)($old['service_id'] ?? '') === (string)$s['service_id'] ? 'selected' : '' ?>>
                        <?= e($s['name']) ?> (<?= e(money($s['price'])) ?>, <?= e((string)$s['duration_minutes']) ?> min)
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="error-text" data-error-for="service_id"><?= e($errors['service_id'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="tech_id">Technician</label>
            <select id="tech_id" name="tech_id" required>
                <option value="">Choose a technician</option>
                <?php foreach ($technicians as $t): ?>
                    <option value="<?= e((string)$t['tech_id']) ?>"
                            <?= (string)($old['tech_id'] ?? '') === (string)$t['tech_id'] ? 'selected' : '' ?>>
                        <?= e($t['full_name']) ?><?= $t['specialization'] ? ' - ' . e($t['specialization']) : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="error-text" data-error-for="tech_id"><?= e($errors['tech_id'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="appointment_time">Date and time</label>
            <input type="datetime-local" id="appointment_time" name="appointment_time" step="<?= SLOT_MINUTES * 60 ?>"
                   value="<?= e($old['appointment_time'] ?? '') ?>" required>
            <small>Open <?= sprintf('%02d:00', SALON_OPEN_HOUR) ?> to <?= sprintf('%02d:00', SALON_CLOSE_HOUR) ?>. Start times every <?= SLOT_MINUTES ?> minutes.</small>
            <span class="error-text" data-error-for="appointment_time"><?= e($errors['appointment_time'] ?? '') ?></span>
        </div>

        <div class="info-panel" id="serviceInfo" hidden></div>

        <div class="availability" id="availability" data-api="<?= e(url('api-availability')) ?>" data-edit="<?= $editing ? '1' : '0' ?>">
            <label for="availabilityDate">Find free times (choose a technician and a service first)</label>
            <input type="date" id="availabilityDate">
            <p class="slots-message muted" role="status" aria-live="polite"></p>
            <div class="chips slots" aria-label="Free start times"></div>
        </div>

        <?php if ($isAdmin): ?>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (Appointment::STATUSES as $st): ?>
                    <option value="<?= e($st) ?>" <?= ($old['status'] ?? 'pending') === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
                <?php endforeach; ?>
            </select>
            <span class="error-text" data-error-for="status"><?= e($errors['status'] ?? '') ?></span>
        </div>
        <?php endif; ?>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Save changes' : ($isAdmin ? 'Create appointment' : 'Confirm booking') ?></button>
            <a class="btn btn-outline" href="<?= e(url('appointments')) ?>">Cancel</a>
        </div>
    </form>
    <?php endif; ?>
</section>

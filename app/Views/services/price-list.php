<div class="page-head">
    <div>
        <h1>Price list</h1>
        <p class="muted">Search our nail services, prices and durations.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('appointment-form')) ?>">Book now</a>
</div>

<form method="get" action="<?= e(BASE_PATH . '/index.php') ?>" class="toolbar" id="serviceSearchForm">
    <input type="hidden" name="route" value="price-list">
    <input type="search" id="serviceSearch" name="q" value="<?= e($q) ?>" placeholder="Search services, e.g. gel" autocomplete="off">
    <button type="submit" class="btn btn-outline btn-sm">Search</button>
</form>

<p id="searchStatus" class="status-line muted" role="status" aria-live="polite"></p>

<div id="serviceResults" class="service-grid" data-api="<?= e(url('api-services')) ?>" data-book="<?= e(url('appointment-form')) ?>">
    <?php if (!$services): ?>
        <p class="muted empty-state">No services match "<?= e($q) ?>".</p>
    <?php endif; ?>
    <?php foreach ($services as $s): ?>
        <article class="service-card">
            <h3><?= e($s['name']) ?></h3>
            <p class="service-price"><?= e(money($s['price'])) ?></p>
            <p class="muted"><?= e((string)$s['duration_minutes']) ?> minutes</p>
            <a class="btn btn-outline btn-sm" href="<?= e(url('appointment-form', ['service_id' => $s['service_id']])) ?>">Book this</a>
        </article>
    <?php endforeach; ?>
</div>

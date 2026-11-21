<section class="hero">
    <p class="hero-kicker">Kigali's nail studio</p>
    <h1>Beautiful nails, booked in minutes.</h1>
    <p class="hero-text">Choose your service, pick your favourite technician and reserve your time online.</p>
    <div class="hero-actions">
        <?php if (is_logged_in()): ?>
            <a class="btn btn-primary" href="<?= e(url('appointment-form')) ?>">Book an appointment</a>
            <a class="btn btn-outline" href="<?= e(url('dashboard')) ?>">Go to dashboard</a>
        <?php else: ?>
            <a class="btn btn-primary" href="<?= e(url('register')) ?>">Create an account</a>
            <a class="btn btn-outline" href="<?= e(url('login')) ?>">Login</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="<?= e(url('price-list')) ?>">View price list</a>
    </div>
</section>

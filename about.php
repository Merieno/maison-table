<?php
require_once __DIR__ . '/config/site.php';
$page = 'about'; $page_title = 'About';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="wrap">
        <p class="eyebrow">Our story</p>
        <h1>About <?= e($BIZ['name']) ?></h1>
        <p><?= e($BIZ['tagline']) ?></p>
    </div>
</section>

<section class="section wrap">
    <div class="split">
        <div class="media reveal">
            <img src="assets/images/about.jpg" alt="<?= e($BIZ['name']) ?>" onerror="this.style.display='none'">
        </div>
        <div class="reveal">
            <p class="eyebrow">Since <?= e($BIZ['year']) ?></p>
            <h2>A room built to linger in.</h2>
            <p><?= e($BIZ['about']) ?></p>
            <p>We opened with a simple idea: cook what the season gives us, keep the menu short, and treat every guest like the first one through the door. That hasn't changed.</p>
            <p>Our kitchen leans <?= e(strtolower($BIZ['cuisine'])) ?> — honest technique, good produce, nothing fussy. The wine list favours small growers, and the bar takes its cocktails seriously.</p>
        </div>
    </div>
</section>

<section class="section wrap">
    <div class="split" style="grid-template-columns:1fr 1.1fr">
        <div class="reveal">
            <p class="eyebrow">The kitchen</p>
            <h2>Led by people who love the work.</h2>
            <p>Our team has cooked in kitchens across the country and come together around one table. The result is food with range but a clear point of view.</p>
            <div class="stat-row">
                <div class="stat"><b>14</b><span>On the team</span></div>
                <div class="stat"><b>40</b><span>Seats</span></div>
                <div class="stat"><b>6</b><span>Course tasting</span></div>
            </div>
        </div>
        <div class="media reveal" style="aspect-ratio:4/5">
            <img src="assets/images/team.jpg" alt="The team" onerror="this.style.display='none'">
        </div>
    </div>
</section>

<section class="band reveal">
    <p class="eyebrow">Come say hello</p>
    <h2>We'd love to have you.</h2>
    <p>Book a table or just drop by — the bar's always open for a glass.</p>
    <a href="reservations.php" class="btn btn-primary">Reserve a table</a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

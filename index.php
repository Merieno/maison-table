<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/site.php';

$featured = $events = $gallery = [];
if ($pdo) {
    try {
        $featured = $pdo->query("SELECT name, description, price FROM menu_items WHERE is_featured = 1 AND is_available = 1 ORDER BY sort_order LIMIT 6")->fetchAll();
        $events   = $pdo->query("SELECT title, description, event_date, event_time FROM events WHERE is_published = 1 AND event_date >= CURDATE() ORDER BY event_date LIMIT 3")->fetchAll();
        $gallery  = $pdo->query("SELECT image, title FROM gallery ORDER BY sort_order LIMIT 3")->fetchAll();
    } catch (PDOException $ex) { /* tables not imported yet — show static fallback */ }
}
$initial = mb_substr($BIZ['name'], 0, 1);
$marquee = ['Seasonal plates', $BIZ['cuisine'], 'Market-led', 'Natural wine', 'Wood-fired', 'Slow evenings'];

$page = 'index';
require __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="hero-grain" aria-hidden="true"></div>

    <div class="hero-inner">
        <p class="eyebrow"><?= e($BIZ['cuisine']) ?> &nbsp;·&nbsp; Est. <?= e($BIZ['year']) ?></p>
        <h1 class="hero-title">
            <span class="line"><span><?= e($BIZ['name']) ?></span></span>
        </h1>
        <p class="hero-sub"><?= e($BIZ['tagline']) ?></p>
        <div class="hero-cta">
            <a href="reservations.php" class="btn btn-primary">Reserve a table</a>
            <a href="menu.php" class="btn btn-ghost">View menu</a>
        </div>
    </div>

    <div class="hero-meta">
        <span><?= e($BIZ['city']) ?></span>
        <span>Dinner &amp; weekend lunch</span>
    </div>
    <a class="scroll-cue" href="#story" aria-label="Scroll down"></a>
</section>

<!-- MARQUEE -->
<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        <?php
        $items = '';
        foreach ($marquee as $w) { $items .= '<span>' . e($w) . '</span>'; }
        echo $items . $items; // duplicated for a seamless loop
        ?>
    </div>
</div>

<!-- ABOUT TEASER -->
<section class="section wrap" id="story">
    <div class="split">
        <div class="media reveal">
            <span class="media-fallback"><?= e($initial) ?></span>
            <img src="assets/images/about.jpg" alt="Inside <?= e($BIZ['name']) ?>" onerror="this.remove()">
        </div>
        <div class="reveal">
            <p class="eyebrow"><span class="idx">01</span>Our story</p>
            <h2>Cooking that follows the seasons.</h2>
            <p><?= e($BIZ['about']) ?></p>
            <p>Every plate starts at the market. The menu shifts with what's good that week, so no two visits are quite the same.</p>
            <div class="stat-row">
                <div class="stat"><b><?= e($BIZ['year']) ?></b><span>Established</span></div>
                <div class="stat"><b>100%</b><span>Seasonal</span></div>
                <div class="stat"><b>★★★★★</b><span>Guest rated</span></div>
            </div>
            <p style="margin-top:2rem"><a href="about.php" class="btn btn-ghost">More about us</a></p>
        </div>
    </div>
</section>

<!-- FEATURED MENU -->
<section class="section wrap">
    <div class="section-head reveal">
        <p class="eyebrow"><span class="idx">02</span>From the kitchen</p>
        <h2>A few of our favourites</h2>
        <p>A taste of the current menu. The full list changes with the season.</p>
    </div>
    <div class="menu-grid reveal">
        <?php if ($featured): foreach ($featured as $d): ?>
            <div class="dish">
                <div>
                    <h4><?= e($d['name']) ?></h4>
                    <p class="desc"><?= e($d['description']) ?></p>
                </div>
                <span class="price">$<?= e(number_format($d['price'], 0)) ?></span>
            </div>
        <?php endforeach; else: ?>
            <p style="color:var(--muted)">Menu loading soon — import <code>database.sql</code> to populate dishes.</p>
        <?php endif; ?>
    </div>
    <p style="margin-top:2.5rem"><a href="menu.php" class="btn btn-primary">See the full menu</a></p>
</section>

<!-- PULL QUOTE -->
<section class="quote-band reveal">
    <div class="wrap">
        <p class="eyebrow">Our philosophy</p>
        <blockquote>We don't write the menu. <span class="mark">The season does</span> — we just cook it well.</blockquote>
        <cite>— The kitchen at <?= e($BIZ['name']) ?></cite>
    </div>
</section>

<!-- RESERVE BAND -->
<section class="band reveal">
    <p class="eyebrow">Join us</p>
    <h2>Reserve your evening.</h2>
    <p>Tables fill quickly on weekends. Book ahead so we can save you the good seat.</p>
    <a href="reservations.php" class="btn btn-primary">Book a table</a>
</section>

<!-- EVENTS -->
<?php if ($events): ?>
<section class="section wrap">
    <div class="section-head reveal">
        <p class="eyebrow"><span class="idx">03</span>What's on</p>
        <h2>Upcoming evenings</h2>
    </div>
    <div class="event-list reveal">
        <?php foreach ($events as $ev): $ts = strtotime($ev['event_date']); ?>
            <div class="event">
                <div class="date">
                    <span class="d"><?= date('d', $ts) ?></span>
                    <span class="m"><?= date('M', $ts) ?></span>
                </div>
                <div>
                    <h4><?= e($ev['title']) ?></h4>
                    <p><?= e($ev['description']) ?></p>
                </div>
                <a href="events.php" class="btn btn-ghost">Details</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- GALLERY STRIP -->
<?php if ($gallery): ?>
<section class="section wrap">
    <div class="section-head reveal">
        <p class="eyebrow"><span class="idx">04</span>The room</p>
        <h2>A look inside</h2>
    </div>
    <div class="gallery-strip reveal">
        <?php foreach ($gallery as $g): ?>
            <a href="gallery.php">
                <img src="assets/images/<?= e($g['image']) ?>" alt="<?= e($g['title']) ?>" onerror="this.parentElement.style.background='var(--surface)'">
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<script src="assets/js/home.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>

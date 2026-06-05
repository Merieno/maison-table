<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/site.php';

$upcoming = $past = [];
if ($pdo) {
    try {
        $upcoming = $pdo->query("SELECT * FROM events WHERE is_published = 1 AND event_date >= CURDATE() ORDER BY event_date")->fetchAll();
        $past     = $pdo->query("SELECT * FROM events WHERE is_published = 1 AND event_date < CURDATE() ORDER BY event_date DESC LIMIT 4")->fetchAll();
    } catch (PDOException $ex) { /* not imported yet */ }
}

function event_row($ev) {
    $ts = strtotime($ev['event_date']);
    $time = !empty($ev['event_time']) ? date('g:i A', strtotime($ev['event_time'])) : '';
    echo '<div class="event">';
    echo '<div class="date"><span class="d">' . date('d', $ts) . '</span><span class="m">' . date('M', $ts) . '</span></div>';
    echo '<div><h4>' . e($ev['title']) . '</h4><p>' . e($ev['description']) . ($time ? ' &middot; ' . e($time) : '') . '</p></div>';
    echo '<a href="reservations.php" class="btn btn-ghost">Reserve</a>';
    echo '</div>';
}

$page = 'events'; $page_title = 'Events';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="wrap">
        <p class="eyebrow">What's on</p>
        <h1>Events</h1>
        <p>Wine dinners, live music, and seasonal one-offs.</p>
    </div>
</section>

<section class="section wrap">
    <div class="section-head reveal"><h2 style="color:var(--gold)">Upcoming</h2></div>
    <?php if ($upcoming): ?>
        <div class="event-list reveal">
            <?php foreach ($upcoming as $ev) event_row($ev); ?>
        </div>
    <?php else: ?>
        <p style="color:var(--muted)">No upcoming events right now — check back soon.</p>
    <?php endif; ?>

    <?php if ($past): ?>
        <div class="section-head reveal" style="margin-top:4rem"><h2 style="color:var(--muted)">Past events</h2></div>
        <div class="event-list reveal" style="opacity:.7">
            <?php foreach ($past as $ev) event_row($ev); ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

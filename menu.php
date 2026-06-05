<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/site.php';

$grouped = [];
if ($pdo) {
    try {
        $rows = $pdo->query("SELECT category, name, description, price FROM menu_items WHERE is_available = 1 ORDER BY category, sort_order, name")->fetchAll();
        foreach ($rows as $r) { $grouped[$r['category']][] = $r; }
    } catch (PDOException $ex) { /* tables not imported yet */ }
}

$page = 'menu'; $page_title = 'Menu';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="wrap">
        <p class="eyebrow">From the kitchen</p>
        <h1>The Menu</h1>
        <p>Seasonal and always changing. Ask your server about today's specials.</p>
    </div>
</section>

<section class="section wrap">
    <?php if ($grouped): ?>
        <?php foreach ($grouped as $cat => $items): ?>
            <div class="reveal" style="margin-bottom:3.5rem">
                <h2 style="font-size:clamp(1.8rem,4vw,2.6rem); color:var(--gold); margin-bottom:1.8rem"><?= e($cat) ?></h2>
                <div class="menu-grid">
                    <?php foreach ($items as $d): ?>
                        <div class="dish">
                            <div>
                                <h4><?= e($d['name']) ?></h4>
                                <p class="desc"><?= e($d['description']) ?></p>
                            </div>
                            <span class="price">$<?= e(number_format($d['price'], 0)) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color:var(--muted)">The menu hasn't been loaded yet. Import <code>database.sql</code> (or add dishes in the admin panel) to populate this page.</p>
    <?php endif; ?>
</section>

<section class="band reveal">
    <p class="eyebrow">Hungry?</p>
    <h2>Save yourself a seat.</h2>
    <a href="reservations.php" class="btn btn-primary">Reserve a table</a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

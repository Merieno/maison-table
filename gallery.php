<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/site.php';

$photos = [];
if ($pdo) {
    try { $photos = $pdo->query("SELECT image, title, caption FROM gallery ORDER BY sort_order, id")->fetchAll(); }
    catch (PDOException $ex) { /* not imported yet */ }
}

$page = 'gallery'; $page_title = 'Gallery';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="wrap">
        <p class="eyebrow">The room</p>
        <h1>Gallery</h1>
        <p>A few moments from the dining room, the pass, and the bar.</p>
    </div>
</section>

<section class="section wrap">
    <?php if ($photos): ?>
        <div class="gallery-strip reveal" style="grid-template-columns:repeat(3,1fr)">
            <?php foreach ($photos as $p): ?>
                <a href="assets/images/<?= e($p['image']) ?>" target="_blank" rel="noopener" title="<?= e($p['caption']) ?>">
                    <img src="assets/images/<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" onerror="this.parentElement.style.background='var(--surface)'">
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="color:var(--muted)">No photos yet. Add them from the admin gallery page or import <code>database.sql</code>.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

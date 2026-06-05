<footer class="site-footer">
    <div class="wrap foot-grid">
        <div>
            <div class="brand"><?= e($BIZ['name']) ?><span style="color:var(--gold)">.</span></div>
            <p style="max-width:34ch"><?= e($BIZ['about']) ?></p>
        </div>

        <div>
            <h5>Visit</h5>
            <p><a href="<?= e($BIZ['maps_url']) ?>" target="_blank" rel="noopener"><?= e($BIZ['address']) ?><br><?= e($BIZ['city']) ?></a></p>
            <p style="margin-top:.8rem"><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $BIZ['phone'])) ?>"><?= e($BIZ['phone']) ?></a></p>
            <p><a href="mailto:<?= e($BIZ['email']) ?>"><?= e($BIZ['email']) ?></a></p>
            <p style="margin-top:1rem; display:flex; gap:1rem">
                <?php if ($BIZ['instagram']): ?><a href="<?= e($BIZ['instagram']) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
                <?php if ($BIZ['facebook']): ?><a href="<?= e($BIZ['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
                <?php if ($BIZ['twitter']): ?><a href="<?= e($BIZ['twitter']) ?>" target="_blank" rel="noopener">Twitter</a><?php endif; ?>
            </p>
        </div>

        <div>
            <h5>Hours</h5>
            <div class="foot-hours">
                <?php foreach ($BIZ['hours'] as $day => $time): ?>
                    <span><?= e($day) ?></span><span style="color:var(--bone-dim)"><?= e($time) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="wrap foot-bottom">
        <span>&copy; <?= date('Y') ?> <?= e($BIZ['name']) ?>. All rights reserved.</span>
        <span>Built with care.</span>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>

<?php
require __DIR__ . '/auth.php';

$stats = ['res'=>0,'pending'=>0,'menu'=>0,'msg'=>0];
$recentRes = $recentMsg = [];
if ($pdo) {
    try {
        $stats['res']     = $pdo->query("SELECT COUNT(*) FROM reservations WHERE res_date >= CURDATE()")->fetchColumn();
        $stats['pending'] = $pdo->query("SELECT COUNT(*) FROM reservations WHERE status='pending'")->fetchColumn();
        $stats['menu']    = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
        $stats['msg']     = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetchColumn();
        $recentRes = $pdo->query("SELECT name,party_size,res_date,res_time,status FROM reservations ORDER BY created_at DESC LIMIT 5")->fetchAll();
        $recentMsg = $pdo->query("SELECT name,subject,created_at FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
    } catch (PDOException $ex) {}
}

$admin_page='dashboard'; $admin_title='Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="stat-cards">
    <div class="card"><div class="n"><?= (int)$stats['res'] ?></div><div class="l">Upcoming bookings</div></div>
    <div class="card"><div class="n"><?= (int)$stats['pending'] ?></div><div class="l">Pending</div></div>
    <div class="card"><div class="n"><?= (int)$stats['menu'] ?></div><div class="l">Menu items</div></div>
    <div class="card"><div class="n"><?= (int)$stats['msg'] ?></div><div class="l">Unread messages</div></div>
</div>

<div class="panel">
    <h2>Recent reservations</h2>
    <?php if ($recentRes): ?>
        <table>
            <tr><th>Guest</th><th>Party</th><th>When</th><th>Status</th></tr>
            <?php foreach ($recentRes as $r): ?>
                <tr>
                    <td><?= e($r['name']) ?></td>
                    <td><?= (int)$r['party_size'] ?></td>
                    <td><?= e(date('M j', strtotime($r['res_date']))) ?> &middot; <?= e(date('g:i A', strtotime($r['res_time']))) ?></td>
                    <td><span class="badge b-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?><p class="empty">No reservations yet.</p><?php endif; ?>
</div>

<div class="panel">
    <h2>Recent messages</h2>
    <?php if ($recentMsg): ?>
        <table>
            <tr><th>From</th><th>Subject</th><th>Received</th></tr>
            <?php foreach ($recentMsg as $m): ?>
                <tr>
                    <td><?= e($m['name']) ?></td>
                    <td><?= e($m['subject'] ?: '—') ?></td>
                    <td class="sub"><?= e(date('M j, g:i A', strtotime($m['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?><p class="empty">No messages yet.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

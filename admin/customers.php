<?php
require __DIR__ . '/auth.php';

$guests=[];
if ($pdo) {
    try {
        $guests=$pdo->query("
            SELECT name, email, phone,
                   COUNT(*) AS visits,
                   MAX(res_date) AS last_visit
            FROM reservations
            GROUP BY email
            ORDER BY visits DESC, last_visit DESC
        ")->fetchAll();
    } catch (PDOException $ex) {}
}

$admin_page='customers'; $admin_title='Customers';
require __DIR__ . '/includes/header.php';
?>
<div class="panel">
    <h2>Guests</h2>
    <p class="sub" style="margin:-.6rem 0 1.2rem">Built automatically from reservation history.</p>
    <?php if($guests):?>
        <table>
            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Last booking</th></tr>
            <?php foreach($guests as $g):?>
                <tr>
                    <td><?=e($g['name'])?></td>
                    <td class="sub"><?=e($g['email'])?></td>
                    <td class="sub"><?=e($g['phone'])?></td>
                    <td><span class="badge b-confirmed"><?=(int)$g['visits']?></span></td>
                    <td class="sub"><?=e(date('M j, Y',strtotime($g['last_visit'])))?></td>
                </tr>
            <?php endforeach;?>
        </table>
    <?php else:?><p class="empty">No guests yet. They'll appear here once reservations come in.</p><?php endif;?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

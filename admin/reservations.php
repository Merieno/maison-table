<?php
require __DIR__ . '/auth.php';
$msg='';
if ($pdo && $_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action']??'';
    try {
        if ($action==='status') {
            $allowed=['pending','confirmed','seated','cancelled'];
            $s=$_POST['status']??'';
            if (in_array($s,$allowed,true)) {
                $pdo->prepare("UPDATE reservations SET status=? WHERE id=?")->execute([$s,(int)$_POST['id']]);
                $msg='Status updated.';
            }
        } elseif ($action==='delete') {
            $pdo->prepare("DELETE FROM reservations WHERE id=?")->execute([(int)$_POST['id']]); $msg='Reservation removed.';
        }
    } catch (PDOException $ex) { $msg='Error: '.$ex->getMessage(); }
}

$filter = $_GET['status'] ?? 'all';
$rows=[];
if ($pdo) {
    if ($filter!=='all' && in_array($filter,['pending','confirmed','seated','cancelled'],true)) {
        $st=$pdo->prepare("SELECT * FROM reservations WHERE status=? ORDER BY res_date, res_time"); $st->execute([$filter]); $rows=$st->fetchAll();
    } else {
        $rows=$pdo->query("SELECT * FROM reservations ORDER BY res_date, res_time")->fetchAll();
    }
}

$admin_page='reservations'; $admin_title='Reservations';
require __DIR__ . '/includes/header.php';
?>
<?php if($msg):?><div class="alert alert-ok"><?=e($msg)?></div><?php endif;?>

<div class="panel">
    <div style="display:flex;gap:.5rem;margin-bottom:1.2rem;flex-wrap:wrap">
        <?php foreach(['all','pending','confirmed','seated','cancelled'] as $f):?>
            <a href="reservations.php?status=<?=$f?>" class="btn btn-sm <?= $filter===$f?'btn-primary':'btn-ghost' ?>"><?=ucfirst($f)?></a>
        <?php endforeach;?>
    </div>
    <?php if($rows):?>
        <table>
            <tr><th>Guest</th><th>Contact</th><th>Party</th><th>Date / time</th><th>Status</th><th></th></tr>
            <?php foreach($rows as $r):?>
                <tr>
                    <td><?=e($r['name'])?><?php if($r['notes']):?><div class="sub"><?=e($r['notes'])?></div><?php endif;?></td>
                    <td class="sub"><?=e($r['email'])?><br><?=e($r['phone'])?></td>
                    <td><?=(int)$r['party_size']?></td>
                    <td><?=e(date('M j, Y',strtotime($r['res_date'])))?><div class="sub"><?=e(date('g:i A',strtotime($r['res_time'])))?></div></td>
                    <td>
                        <form method="post" class="inline-form">
                            <input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?=$r['id']?>">
                            <select name="status" onchange="this.form.submit()" style="background:var(--espresso);border:1px solid var(--line);color:var(--bone);padding:.3rem .5rem;border-radius:4px;font-size:.8rem">
                                <?php foreach(['pending','confirmed','seated','cancelled'] as $s):?>
                                    <option value="<?=$s?>" <?=$r['status']===$s?'selected':''?>><?=ucfirst($s)?></option>
                                <?php endforeach;?>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="post" class="inline-form" onsubmit="return confirm('Delete this reservation?')">
                            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>">
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach;?>
        </table>
    <?php else:?><p class="empty">No reservations<?= $filter!=='all'?' with this status':'' ?>.</p><?php endif;?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

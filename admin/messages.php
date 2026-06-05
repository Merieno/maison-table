<?php
require __DIR__ . '/auth.php';
$msg='';
if ($pdo && $_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action']??'';
    try {
        if ($action==='read')        { $pdo->prepare("UPDATE messages SET is_read=1 WHERE id=?")->execute([(int)$_POST['id']]); }
        elseif ($action==='unread')  { $pdo->prepare("UPDATE messages SET is_read=0 WHERE id=?")->execute([(int)$_POST['id']]); }
        elseif ($action==='delete')  { $pdo->prepare("DELETE FROM messages WHERE id=?")->execute([(int)$_POST['id']]); $msg='Message deleted.'; }
    } catch (PDOException $ex) { $msg='Error: '.$ex->getMessage(); }
}
$rows = $pdo ? $pdo->query("SELECT * FROM messages ORDER BY is_read, created_at DESC")->fetchAll() : [];

$admin_page='messages'; $admin_title='Messages';
require __DIR__ . '/includes/header.php';
?>
<?php if($msg):?><div class="alert alert-ok"><?=e($msg)?></div><?php endif;?>

<div class="panel">
    <h2>Inbox</h2>
    <?php if($rows):?>
        <?php foreach($rows as $m):?>
            <div style="border-bottom:1px solid var(--line);padding:1.1rem 0">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
                    <div>
                        <strong><?=e($m['name'])?></strong>
                        <?= $m['is_read']?'':'<span class="badge b-new" style="margin-left:.5rem">New</span>' ?>
                        <div class="sub"><a href="mailto:<?=e($m['email'])?>" style="color:var(--gold)"><?=e($m['email'])?></a> &middot; <?=e(date('M j, Y g:i A',strtotime($m['created_at'])))?></div>
                    </div>
                    <div class="actions">
                        <form method="post" class="inline-form">
                            <input type="hidden" name="action" value="<?= $m['is_read']?'unread':'read' ?>"><input type="hidden" name="id" value="<?=$m['id']?>">
                            <button class="btn btn-ghost btn-sm"><?= $m['is_read']?'Mark unread':'Mark read' ?></button>
                        </form>
                        <form method="post" class="inline-form" onsubmit="return confirm('Delete this message?')">
                            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$m['id']?>">
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
                <?php if($m['subject']):?><div style="margin-top:.6rem;color:var(--bone-dim)"><em><?=e($m['subject'])?></em></div><?php endif;?>
                <p style="margin-top:.4rem;color:var(--bone-dim);white-space:pre-wrap"><?=e($m['body'])?></p>
            </div>
        <?php endforeach;?>
    <?php else:?><p class="empty">No messages yet.</p><?php endif;?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require __DIR__ . '/auth.php';
$msg=''; $err='';

if ($pdo && $_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action']??'';
    try {
        if ($action==='save') {
            $id=(int)($_POST['id']??0);
            $data=[trim($_POST['title']??''),trim($_POST['description']??''),$_POST['event_date']??'',($_POST['event_time']??'')?:null,(int)!empty($_POST['is_published'])];
            if ($data[0]==='' || !strtotime($data[2])) { $err='Title and a valid date are required.'; }
            elseif ($id) {
                $pdo->prepare("UPDATE events SET title=?,description=?,event_date=?,event_time=?,is_published=? WHERE id=?")->execute([...$data,$id]); $msg='Event updated.';
            } else {
                $pdo->prepare("INSERT INTO events (title,description,event_date,event_time,is_published) VALUES (?,?,?,?,?)")->execute($data); $msg='Event added.';
            }
        } elseif ($action==='delete') {
            $pdo->prepare("DELETE FROM events WHERE id=?")->execute([(int)$_POST['id']]); $msg='Event deleted.';
        }
    } catch (PDOException $ex) { $err='Error: '.$ex->getMessage(); }
}

$edit=null;
if ($pdo && isset($_GET['edit'])) { $st=$pdo->prepare("SELECT * FROM events WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch(); }
$events = $pdo ? $pdo->query("SELECT * FROM events ORDER BY event_date DESC")->fetchAll() : [];

$admin_page='events'; $admin_title='Events';
require __DIR__ . '/includes/header.php';
?>
<?php if($msg):?><div class="alert alert-ok"><?=e($msg)?></div><?php endif;?>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>

<div class="panel">
    <h2><?= $edit?'Edit event':'Add an event' ?></h2>
    <form method="post" action="events.php">
        <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=$edit['id']??''?>">
        <div class="field"><label>Title</label><input name="title" value="<?=e($edit['title']??'')?>" required></div>
        <div class="field"><label>Description</label><textarea name="description" rows="2"><?=e($edit['description']??'')?></textarea></div>
        <div class="row3">
            <div class="field"><label>Date</label><input type="date" name="event_date" value="<?=e($edit['event_date']??'')?>" required></div>
            <div class="field"><label>Time</label><input type="time" name="event_time" value="<?=e($edit['event_time']??'')?>"></div>
            <div class="field" style="display:flex;align-items:end;padding-bottom:.6rem">
                <label style="display:flex;gap:.4rem;align-items:center;text-transform:none;letter-spacing:0"><input type="checkbox" name="is_published" style="width:auto" <?=(!$edit||!empty($edit['is_published']))?'checked':''?>> Published</label>
            </div>
        </div>
        <button class="btn btn-primary"><?= $edit?'Save changes':'Add event' ?></button>
        <?php if($edit):?><a href="events.php" class="btn btn-ghost">Cancel</a><?php endif;?>
    </form>
</div>

<div class="panel">
    <h2>All events</h2>
    <?php if($events):?>
        <table>
            <tr><th>Event</th><th>Date</th><th>Status</th><th></th></tr>
            <?php foreach($events as $ev):?>
                <tr>
                    <td><?=e($ev['title'])?><div class="sub"><?=e($ev['description'])?></div></td>
                    <td><?=e(date('M j, Y',strtotime($ev['event_date'])))?><?php if($ev['event_time']):?><div class="sub"><?=e(date('g:i A',strtotime($ev['event_time'])))?></div><?php endif;?></td>
                    <td><?= $ev['is_published']?'<span class="badge b-confirmed">Live</span>':'<span class="badge b-seated">Draft</span>' ?></td>
                    <td class="actions">
                        <a href="events.php?edit=<?=$ev['id']?>" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="post" class="inline-form" onsubmit="return confirm('Delete this event?')">
                            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$ev['id']?>">
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach;?>
        </table>
    <?php else:?><p class="empty">No events yet.</p><?php endif;?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

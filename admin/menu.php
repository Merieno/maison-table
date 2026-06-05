<?php
require __DIR__ . '/auth.php';
$msg=''; $err='';

if ($pdo && $_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action==='save') {
            $id   = (int)($_POST['id'] ?? 0);
            $data = [
                trim($_POST['category']??''), trim($_POST['name']??''), trim($_POST['description']??''),
                (float)($_POST['price']??0), (int)!empty($_POST['is_featured']),
                (int)!empty($_POST['is_available']), (int)($_POST['sort_order']??0)
            ];
            if ($data[0]==='' || $data[1]==='') { $err='Category and name are required.'; }
            elseif ($id) {
                $st=$pdo->prepare("UPDATE menu_items SET category=?,name=?,description=?,price=?,is_featured=?,is_available=?,sort_order=? WHERE id=?");
                $st->execute([...$data,$id]); $msg='Dish updated.';
            } else {
                $st=$pdo->prepare("INSERT INTO menu_items (category,name,description,price,is_featured,is_available,sort_order) VALUES (?,?,?,?,?,?,?)");
                $st->execute($data); $msg='Dish added.';
            }
        } elseif ($action==='delete') {
            $pdo->prepare("DELETE FROM menu_items WHERE id=?")->execute([(int)$_POST['id']]); $msg='Dish deleted.';
        }
    } catch (PDOException $ex) { $err='Error: '.$ex->getMessage(); }
}

$edit=null;
if ($pdo && isset($_GET['edit'])) {
    $st=$pdo->prepare("SELECT * FROM menu_items WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch();
}
$items = $pdo ? $pdo->query("SELECT * FROM menu_items ORDER BY category, sort_order, name")->fetchAll() : [];

$admin_page='menu'; $admin_title='Menu';
require __DIR__ . '/includes/header.php';
?>
<?php if($msg):?><div class="alert alert-ok"><?=e($msg)?></div><?php endif;?>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>

<div class="panel">
    <h2><?= $edit ? 'Edit dish' : 'Add a dish' ?></h2>
    <form method="post" action="menu.php">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $edit['id']??'' ?>">
        <div class="row2">
            <div class="field"><label>Category</label><input name="category" value="<?=e($edit['category']??'')?>" placeholder="Starters / Mains / Desserts / Drinks" required></div>
            <div class="field"><label>Name</label><input name="name" value="<?=e($edit['name']??'')?>" required></div>
        </div>
        <div class="field"><label>Description</label><textarea name="description" rows="2"><?=e($edit['description']??'')?></textarea></div>
        <div class="row3">
            <div class="field"><label>Price</label><input type="number" step="0.01" name="price" value="<?=e($edit['price']??'0')?>"></div>
            <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="<?=e($edit['sort_order']??'0')?>"></div>
            <div class="field" style="display:flex;gap:1.5rem;align-items:end;padding-bottom:.6rem">
                <label style="display:flex;gap:.4rem;align-items:center;text-transform:none;letter-spacing:0"><input type="checkbox" name="is_featured" style="width:auto" <?=!empty($edit['is_featured'])?'checked':''?>> Featured</label>
                <label style="display:flex;gap:.4rem;align-items:center;text-transform:none;letter-spacing:0"><input type="checkbox" name="is_available" style="width:auto" <?= (!$edit || !empty($edit['is_available']))?'checked':''?>> Available</label>
            </div>
        </div>
        <button class="btn btn-primary"><?= $edit?'Save changes':'Add dish' ?></button>
        <?php if($edit):?><a href="menu.php" class="btn btn-ghost">Cancel</a><?php endif;?>
    </form>
</div>

<div class="panel">
    <h2>All dishes</h2>
    <?php if($items):?>
        <table>
            <tr><th>Dish</th><th>Category</th><th>Price</th><th>Flags</th><th></th></tr>
            <?php foreach($items as $it):?>
                <tr>
                    <td><?=e($it['name'])?><div class="sub"><?=e($it['description'])?></div></td>
                    <td><?=e($it['category'])?></td>
                    <td>$<?=e(number_format($it['price'],2))?></td>
                    <td>
                        <?= $it['is_featured']?'<span class="badge b-new">Featured</span> ':'' ?>
                        <?= $it['is_available']?'':'<span class="badge b-cancelled">Hidden</span>' ?>
                    </td>
                    <td class="actions">
                        <a href="menu.php?edit=<?=$it['id']?>" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="post" class="inline-form" onsubmit="return confirm('Delete this dish?')">
                            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$it['id']?>">
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach;?>
        </table>
    <?php else:?><p class="empty">No dishes yet — add one above.</p><?php endif;?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

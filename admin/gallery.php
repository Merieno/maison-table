<?php
require __DIR__ . '/auth.php';
$msg=''; $err='';
$uploadDir = __DIR__ . '/../assets/images/';

if ($pdo && $_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action']??'';
    try {
        if ($action==='upload' && isset($_FILES['photo'])) {
            $f=$_FILES['photo'];
            if ($f['error']!==UPLOAD_ERR_OK) { $err='Upload failed (code '.$f['error'].').'; }
            else {
                $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
                $type=mime_content_type($f['tmp_name']);
                if (!isset($allowed[$type])) { $err='Only JPG, PNG, WEBP or GIF allowed.'; }
                elseif ($f['size']>5*1024*1024) { $err='Max file size is 5 MB.'; }
                else {
                    if (!is_dir($uploadDir)) @mkdir($uploadDir,0775,true);
                    $fname='gal_'.time().'_'.bin2hex(random_bytes(4)).'.'.$allowed[$type];
                    if (move_uploaded_file($f['tmp_name'],$uploadDir.$fname)) {
                        $st=$pdo->prepare("INSERT INTO gallery (title,image,caption,sort_order) VALUES (?,?,?,?)");
                        $st->execute([trim($_POST['title']??''),$fname,trim($_POST['caption']??''),(int)($_POST['sort_order']??0)]);
                        $msg='Photo uploaded.';
                    } else { $err='Could not move uploaded file. Check folder permissions on assets/images/.'; }
                }
            }
        } elseif ($action==='delete') {
            $st=$pdo->prepare("SELECT image FROM gallery WHERE id=?"); $st->execute([(int)$_POST['id']]); $img=$st->fetchColumn();
            $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([(int)$_POST['id']]);
            if ($img && is_file($uploadDir.$img)) @unlink($uploadDir.$img);
            $msg='Photo deleted.';
        }
    } catch (Exception $ex) { $err='Error: '.$ex->getMessage(); }
}

$photos = $pdo ? $pdo->query("SELECT * FROM gallery ORDER BY sort_order, id")->fetchAll() : [];

$admin_page='gallery'; $admin_title='Gallery';
require __DIR__ . '/includes/header.php';
?>
<?php if($msg):?><div class="alert alert-ok"><?=e($msg)?></div><?php endif;?>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>

<div class="panel">
    <h2>Upload a photo</h2>
    <form method="post" action="gallery.php" enctype="multipart/form-data">
        <input type="hidden" name="action" value="upload">
        <div class="row2">
            <div class="field"><label>Title</label><input name="title" placeholder="e.g. The dining room"></div>
            <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <div class="field"><label>Caption</label><input name="caption"></div>
        <div class="field"><label>Image file</label><input type="file" name="photo" accept="image/*" required></div>
        <button class="btn btn-primary">Upload</button>
    </form>
</div>

<div class="panel">
    <h2>Gallery (<?=count($photos)?>)</h2>
    <?php if($photos):?>
        <div class="gal-grid">
            <?php foreach($photos as $p):?>
                <div class="gal-item">
                    <img src="../assets/images/<?=e($p['image'])?>" alt="<?=e($p['title'])?>" onerror="this.style.opacity=.3">
                    <div class="meta">
                        <span><?=e($p['title']?:$p['image'])?></span>
                        <form method="post" class="inline-form" onsubmit="return confirm('Delete this photo?')">
                            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$p['id']?>">
                            <button class="btn btn-danger btn-sm">×</button>
                        </form>
                    </div>
                </div>
            <?php endforeach;?>
        </div>
    <?php else:?><p class="empty">No photos yet.</p><?php endif;?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require __DIR__ . '/auth.php';
$msg=''; $err='';

if ($pdo && $_SERVER['REQUEST_METHOD']==='POST') {
    $cur=$_POST['current']??''; $new=$_POST['new']??''; $conf=$_POST['confirm']??'';
    $st=$pdo->prepare("SELECT * FROM admins WHERE id=?"); $st->execute([$_SESSION['admin_id']]); $admin=$st->fetch();
    if (!$admin || !password_verify($cur,$admin['password'])) { $err='Current password is incorrect.'; }
    elseif (strlen($new)<6) { $err='New password must be at least 6 characters.'; }
    elseif ($new!==$conf) { $err='New passwords do not match.'; }
    else {
        $pdo->prepare("UPDATE admins SET password=? WHERE id=?")->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['admin_id']]);
        $msg='Password updated.';
    }
}

$admin_page='settings'; $admin_title='Settings';
require __DIR__ . '/includes/header.php';
?>
<?php if($msg):?><div class="alert alert-ok"><?=e($msg)?></div><?php endif;?>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>

<div class="panel" style="max-width:520px">
    <h2>Change password</h2>
    <form method="post" action="settings.php">
        <div class="field"><label>Current password</label><input type="password" name="current" required></div>
        <div class="field"><label>New password</label><input type="password" name="new" required></div>
        <div class="field"><label>Confirm new password</label><input type="password" name="confirm" required></div>
        <button class="btn btn-primary">Update password</button>
    </form>
</div>

<div class="panel" style="max-width:520px">
    <h2>Business details</h2>
    <p class="sub">Name, contact, hours and socials are managed in <code>config/site.php</code>. Edit that file to update them across the whole site.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

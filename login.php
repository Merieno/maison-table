<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/site.php';

if (!empty($_SESSION['admin_id'])) { header('Location: admin/dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if (!$pdo) {
        $error = 'Database unavailable.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($pass, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: admin/dashboard.php'); exit;
        }
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — <?= e($BIZ['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500&family=Archivo:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display:grid;place-items:center;min-height:100vh;padding:2rem">
    <div style="width:min(92%,420px)">
        <div style="text-align:center;margin-bottom:2rem">
            <a class="brand" href="index.php" style="font-family:var(--ff-display);font-size:1.6rem"><?= e($BIZ['name']) ?><span style="color:var(--gold)">.</span></a>
            <p class="eyebrow" style="margin-top:.6rem">Admin access</p>
        </div>
        <?php if ($error): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="login.php" style="background:var(--espresso-2);border:1px solid var(--line);padding:2rem;border-radius:4px">
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Sign in</button>
        </form>
        <p style="text-align:center;margin-top:1.5rem"><a href="index.php" style="color:var(--muted);font-size:.85rem">← Back to site</a></p>
    </div>
</body>
</html>

<?php
/** Admin layout top. Set $admin_page and $admin_title before including. */
$admin_page  = $admin_page ?? '';
$admin_title = isset($admin_title) ? $admin_title . ' — Admin' : 'Admin';

$nav = [
    'dashboard'    => 'Dashboard',
    'reservations' => 'Reservations',
    'menu'         => 'Menu',
    'gallery'      => 'Gallery',
    'events'       => 'Events',
    'messages'     => 'Messages',
    'customers'    => 'Customers',
    'settings'     => 'Settings',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($admin_title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500&family=Archivo:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin">
    <aside class="sidebar">
        <a class="a-brand" href="dashboard.php"><?= e($BIZ['name']) ?><span>.</span></a>
        <nav>
            <?php foreach ($nav as $slug => $label): ?>
                <a href="<?= $slug ?>.php" class="<?= $admin_page === $slug ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="side-foot">
            <a href="../index.php" target="_blank">View site ↗</a>
            <a href="../logout.php" class="logout">Sign out</a>
        </div>
    </aside>
    <main class="content">
        <header class="a-top">
            <h1><?= e($nav[$admin_page] ?? 'Admin') ?></h1>
            <span class="who">Hi, <?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
        </header>
        <div class="a-body">

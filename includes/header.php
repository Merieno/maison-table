<?php
/**
 * Shared header. Set $page (filename slug) and optionally $page_title
 * before including this file.
 *   $page = 'menu'; $page_title = 'Menu';
 *   require __DIR__ . '/includes/header.php';
 */
require_once __DIR__ . '/../config/site.php';
$page       = $page ?? '';
$page_title = isset($page_title) ? $page_title . ' — ' . $BIZ['name'] : $BIZ['name'];

$links = [
    'index'        => 'Home',
    'about'        => 'About',
    'menu'         => 'Menu',
    'gallery'      => 'Gallery',
    'events'       => 'Events',
    'reservations' => 'Reserve',
    'contact'      => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($BIZ['tagline']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400&family=Archivo:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php"><?= e($BIZ['name']) ?><span>.</span></a>
    <nav class="nav">
        <?php foreach ($links as $slug => $label): ?>
            <a href="<?= $slug ?>.php" class="<?= $page === $slug ? 'active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <button class="nav-toggle" aria-label="Menu"><span></span><span></span><span></span></button>
</header>

<?php
/**
 * Included at the very top of every admin page.
 * Blocks access unless logged in, and loads config + DB.
 */
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/site.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

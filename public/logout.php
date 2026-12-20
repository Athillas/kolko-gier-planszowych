<?php
declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !isset($_POST['csrf'], $_SESSION['csrf'])
    || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    header('Location: panel.php');
    exit;
}

$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
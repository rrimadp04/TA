<?php
session_start();
if (!isset($_SESSION['logged_in'])) header("Location:index.php");
$id = $_GET['id'] ?? null;
if ($id !== null && isset($_SESSION['contacts'][$id])) {
    $photo = $_SESSION['contacts'][$id]['foto'] ?? '';
    if ($photo && file_exists(__DIR__.'/uploads/'.$photo)) @unlink(__DIR__.'/uploads/'.$photo);
    unset($_SESSION['contacts'][$id]);
    $_SESSION['contacts'] = array_values($_SESSION['contacts']);
}
header("Location: dashboard.php");
exit;

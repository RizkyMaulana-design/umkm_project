<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
}
header("Location: index.php");
?>
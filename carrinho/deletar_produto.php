<?php
session_start();
require 'db.php';

if ($_SESSION['papel'] != 'admin') {
    header("Location: home.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
$stmt->execute([$id]);

header("Location: admin.php");
?>
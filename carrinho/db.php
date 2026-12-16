<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mini_loja";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Falha na conexão: " . $e->getMessage());
}
?>

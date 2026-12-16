<?php
session_start();
require 'db.php';

if(!isset($_SESSION['usuario_id'])) {
    header("location: index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$produto_id = $_POST['produto_id'];
$quantidade = 1;

$stmt = $pdo->prepare("SELECT * FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
$stmt->execute([$usuario_id, $produto_id]);
$item = $stmt->fetch();

if($item) {
    // Atualiza a quantidade e o preço total do item no carrinho
    $nova_quantidade = $item['quantidade'] + $quantidade;
    $novo_preco_total = $nova_quantidade * $item['preco_total'] / $item['quantidade'];
    $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = ?, preco_total = ? WHERE id = ?");
    $stmt->execute([$nova_quantidade, $novo_preco_total, $item['id']]);
} else {
    // Se o item não existe, insere um novo item no carrinho
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$produto_id]);
    $produto = $stmt->fetch();

    if ($produto) {
        $preco_total = $produto['preco'] * $quantidade;

        // Corrigido o erro no comando SQL
        $stmt = $pdo->prepare("INSERT INTO carrinho (usuario_id, produto_id, quantidade, preco_total) VALUES (?, ?, ?, ?)");
        $stmt->execute([$usuario_id, $produto_id, $quantidade, $preco_total]);
    }
}

header("Location: carrinho.php");
exit;
?>

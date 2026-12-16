<?php
session_start();
require 'db.php';
if(!isset($_SESSION['usuario_id'])) {
    header("location: index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$stmt = $pdo->prepare("
    SELECT produtos.nome, produtos.imagem, carrinho.quantidade, carrinho.preco_total
    FROM carrinho
    JOIN produtos ON carrinho.produto_id = produtos.id
    WHERE carrinho.usuario_id = ?
");

$stmt->execute([$usuario_id]);
$itens_carrinho = $stmt->fetchAll();

$total_carrinho = 0;
foreach ($itens_carrinho as $item) {
    $total_carrinho += $item['preco_total'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Meu Carrinho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="">
<nav>
    <a href="logout.php">Sair</a>
    <a href="home.php">Continuar Comprando</a>
</nav>

<div class="container">
    <h1>Meu Carrinho</h1>
    
    <?php if (empty($itens_carrinho)): ?>
        <p>Seu carrinho está vazio.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Preço Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens_carrinho as $item): ?>
                    <tr>
                        <td>
                            <img src="imagens/<?= htmlspecialchars($item['imagem']) ?>" width="50" height="50" alt="<?= htmlspecialchars($item['nome']) ?>">
                            <?= htmlspecialchars($item['nome']) ?>
                        </td>
                        <td><?= $item['quantidade'] ?></td>
                        <td>R$ <?= number_format($item['preco_total'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3>Total do Carrinho: R$ <?= number_format($total_carrinho, 2, ',', '.') ?></h3>
    <?php endif; ?>

    <a href="home.php" class="btn btn-primary">Continuar Comprando</a>
    <a href="finalizar_compra.php" class="btn btn-success">Finalizar Compra</a>
</div>
</body>
</html>

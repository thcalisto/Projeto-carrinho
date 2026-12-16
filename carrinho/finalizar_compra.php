<?php
session_start();
require 'db.php';
if(!isset($_SESSION['usuario_id'])) {
    header("location: index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$stmt = $pdo->prepare("
    SELECT produtos.nome, carrinho.quantidade, carrinho.preco_total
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


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $stmt = $pdo->prepare("DELETE FROM carrinho WHERE usuario_id = ?");
    $stmt->execute([$usuario_id]);

    $mensagem_sucesso = "Compra finalizada com sucesso! Obrigado por comprar conosco.";
    $itens_carrinho = [];
    $total_carrinho = 0;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="">
<div class="container my-5">
    <h2 class="text-center mb-4">Finalizar Compra</h2>

    <?php if (!empty($mensagem_sucesso)): ?>
        <div class="alert alert-success text-center"><?= htmlspecialchars($mensagem_sucesso) ?></div>
    <?php endif; ?>

    <?php if (empty($itens_carrinho)): ?>
        <p class="text-center">Seu carrinho está vazio. <a href="home.php">Continue comprando</a></p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Preço Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens_carrinho as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nome']) ?></td>
                        <td><?= $item['quantidade'] ?></td>
                        <td>R$ <?= number_format($item['preco_total'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h4 class="text-end">Total da Compra: R$ <?= number_format($total_carrinho, 2, ',', '.') ?></h4>

        <form method="POST" action="">
            <button type="submit" class="btn btn-success w-100 mt-3">Confirmar Compra</button>
        </form>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="home.php" class="btn btn-outline-secondary">Continuar Comprando</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

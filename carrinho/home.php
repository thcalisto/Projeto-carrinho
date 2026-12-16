<?php
session_start();

require 'db.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: index.php");
    exit;
}
$stmt = $pdo->query(" SELECT * FROM produtos");

$produtos = $stmt->fetchAll();



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Loja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Mini Loja</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if ($_SESSION['papel'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Administração</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="home.php">Menu Principal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light" href="logout.php">Sair</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Lista de Produtos -->
<div class="container">
    <div class="row">
        <?php foreach ($produtos as $produto): ?>
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="imagens/<?= htmlspecialchars($produto['imagem']) ?>" class="card-img-top" alt="<?= htmlspecialchars($produto['nome']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($produto['nome']) ?></h5>
                        <p class="card-text text-muted"><?= htmlspecialchars($produto['descricao']) ?></p>
                        <p class="card-text fw-bold">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>
                        <form method="POST" action="adicionar_ao_carrinho.php" class="mt-auto">
                            <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                            <button type="submit" class="btn btn-primary w-100">Comprar</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

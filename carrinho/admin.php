<?php
 session_start();
 require 'db.php';

 if($_SESSION['papel'] != 'admin'){
    header("Location: home.php");
    exit;
 }

 try {
    $stmt = $pdo->query(" SELECT * FROM produtos");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
 } catch( Exeption $e){
    echo "Erro ao buscar os produtos:" .$e->getMessage();
 }


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Administração</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="">
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Painel de Administração</h1>
        <a href="logout.php" class="btn btn-outline-secondary">Sair</a>
    </div>
    
    <a href="adicionar_produto.php" class="btn btn-primary mb-3">Adicionar Produto</a>
    
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><?= htmlspecialchars($produto['nome']) ?></td>
                    <td><?= htmlspecialchars($produto['descricao']) ?></td>
                    <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($produto['quantidade']) ?></td>
                    <td>
                        <a href="editar_produto.php?id=<?= $produto['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="deletar_produto.php?id=<?= $produto['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

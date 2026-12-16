<?php
session_start();
require 'db.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];
    $stmt =$pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND senha = ?");
    $stmt->execute([$usuario,$senha]);
    $usuario =$stmt->fetch();
if($usuario){
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['papel'] = $usuario['papel'];
    header("Location:home.php");
}else{
    $erro = " Falha ao logar, verifique suas credenciais";
}
}




?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="">
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-4">
        <h2 class="text-center mb-4">Login</h2>
        
        <?php if (isset($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="usuario" class="form-label">Nome de usuário</label>
                <input type="text" name="usuario" id="usuario" class="form-control" placeholder="Digite seu nome de usuário" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" name="senha" id="senha" class="form-control" placeholder="Digite sua senha" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
        
        <p class="text-center mt-3">Não possui conta? <a href="registrar.php">Registre-se</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

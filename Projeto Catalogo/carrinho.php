<?php
session_start();

// Se o usuário não estiver logado, manda para o login
if (!isset($_SESSION['usuario_email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Carrinho - CatalogoFlix</title>
  <link rel="icon" href="./img/logo2.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-center">

      <a class="navbar-brand fw-bold text-warning" href="index.php">🎬 CatalogoFlix</a>

      <div class="text-light">
        <span class="me-3">👋 Olá, <strong><?= $_SESSION['usuario_email']; ?></strong></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Sair</a>
      </div>
    </div>
  </nav>

<div class="container mt-5">
  <h2 class="stark">🛒 Seu Carrinho</h2>
  <ul class="list-group mb-4" id="carrinho"></ul>

  <div class="text-center">
    <a href="pagamento.php" class="btn btn-success">Ir para Pagamento</a>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>

<?php
session_start();

// Protege a página caso o usuário não esteja logado
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alimentos - CatalogoFlix</title>
  <link rel="icon" href="./img/logo2.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

  <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">CatalogoFlix 🎬</a>
      <a href="carrinho.php" class="btn btn-warning">🛒 Carrinho</a>
    </div>
  </nav>

  <div class="container mt-5">
    <h2 class="stark">🍿 Alimentos</h2> 
    
    <div class="row" id="lista-alimentos">

      <!-- Pipoca grande -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://uploads.maisgoias.com.br/2020/08/pipoca.jpg" class="card-img-top" alt="Pipoca" style="height: 250px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Pipoca Grande</h5>
            <p class="card-text">Pipoca salgada com a melhor manteiga.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 30,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Pipoca Grande', 20.00, 'img/pipoca.jpg')">
                +
              </button>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
            </div>
          </div>
        </div>
      </div>

      <!-- pipoca media -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://uploads.maisgoias.com.br/2020/08/pipoca.jpg " class="card-img-top" alt="Refrigerante" style="height: 250px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Pipoca Media</h5>
            <p class="card-text">Pipoca salgada com a melhor manteiga.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 20,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Refrigerante 600ml', 10.00, 'img/refri.jpg')">
                +
              </button>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
            </div>
          </div>
        </div>
      </div>

      <!-- pipca pequena -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://uploads.maisgoias.com.br/2020/08/pipoca.jpg" class="card-img-top" alt="Chocolate" style="height: 250px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Pipoca Pequena</h5>
            <p class="card-text">Pipoca salgada com a melhor manteiga</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 10,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              +
              </button>
            
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- refrigerante grande -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://blog.caviarcriativo.com/wp-content/uploads/2025/03/logotipo-coca-cola.png" class="card-img-top" alt="Batata Frita" style="height: 250px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Refrigerante Coca Cola</h5>
            <p class="card-text">A bebida mais refrescante que voce pode ter.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 25,00</span>
              <button class="btn btn-warning" onclick="+('Batata Frita', 15.00, 'img/batata.jpg')">
                +
              </button>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
              
            </div>
          </div>
        </div>
      </div>

      <!-- refrigerante medio -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://e1.pxfuel.com/desktop-wallpaper/437/927/desktop-wallpaper-pepsi-cola-blue-backgrounds-background-pepsi.jpg" class="card-img-top" alt="Lanche Artesanal" style="height: 250px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Refrigerante Pepsi</h5>
            <p class="card-text">A bebida mais refrescante que voce pode ter.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 20,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Lanche Artesanal', 25.00, 'img/lanche.jpg')">
                +
              </button>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
            </div>
          </div>
        </div>
      </div>

      <!-- refrigerante pequeno -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://i.pinimg.com/originals/a1/8d/16/a18d16418a1a074b79b21c3b1c0ad0cd.jpg" class="card-img-top" alt="Sorvete" style="height: 250px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Refrigerante Guarana Antarctica</h5>
            <p class="card-text">A bebida mais refrescante que voce pode ter.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 15,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Sorvete', 12.00, 'img/sorvete.jpg')">
                +
              </button>

              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
            </div>
          </div>
        </div>
      </div>

      <!-- combo grande -->
     
       <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIUu2YVw4EgmbcjzBv60kH5OPNdtwqTczZdA&s">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Combo grande</h5>
            <p class="card-text">O melhor combo para voce e sua famila.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 70,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Sorvete', 12.00, 'img/sorvete.jpg')">
                +
              </button>

              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
            </div>
          </div>
        </div>
      </div>

       

       <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS_gDCPT5EWWx63CpioHUaewDsecurY7PQmAA&s">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Combo Medio</h5>
            <p class="card-text">O melhor combo para voce e sua famila.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 60,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Sorvete', 12.00, 'img/sorvete.jpg')">
                +
              </button>

              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
            </div>
          </div>
        </div>
      </div>

        
             

      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSlkThj3Py89qKX4ZpRagQFkzaZuy3fr-Lcpg&s">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Combo Pequeno</h5>
            <p class="card-text">O melhor combo para voce e sua famila.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-1 fw-bold text-success">R$ 40,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Sorvete', 12.00, 'img/sorvete.jpg')">
                +
              </button>

              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
              -
            </div>
          </div>
        </div>
      </div>

      <!-- Botão de Finalizar Compra fixo -->
<div class="fixed-bottom text-center mb-4">
  <a href="carrinho.php" class="btn btn-warning btn-lg px-5 py-2" style="font-size: 1.4rem;">
    🛍️ Finalizar Compra
  </a>
</div>



  <script src="script.js"></script>
</body>
</html>


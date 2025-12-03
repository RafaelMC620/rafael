<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header('Location: auth/login.php');
}

$usuario = $_SESSION['usuario'];
?>

<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Início</title>
</head>

<body class="bg-dark">

  <nav class="navbar navbar-expand-lg navbar-dark bg-warning shadow">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="index.php">Sistema</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarScroll">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="?pagina=cadastrar">Cadastrar</a></li>
          <li class="nav-item"><a class="nav-link active" href="?pagina=venda">Vendas</a></li>
          <li class="nav-item"><a class="nav-link active" href="?pagina=listar">Listar</a></li>
        </ul>
        <form class="d-flex mb-4 shadow-sm">
          <input name="busca" class="form-control me-2" type="search" required placeholder="Pesquisa"
          value="<?= isset($_GET['busca']) ? $_GET['busca'] : '' ?>">
          <button class="btn btn-outline-light" type="submit" id="button-addon1">Buscar</button>
        </form>
      </div>
    </div>
  </nav>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <div class="container mt-5">

    <ul class="navbar-nav align-items-center mb-5">
      <div class="btn btn-light d-flex align-items-center"
        style="border-radius: 20px; font-weight: 500;"
        href="?pagina=sair">
        <span class="navbar-text me-3 d-flex align-items-center" style="font-size: 15px;">
          <i class="bi bi-person-circle fs-5 me-1"></i>
          <?= $usuario ?>
        </span>
        <a class="btn btn-dark btn-sm d-flex align-items-center px-3"
          style="border-radius: 20px; font-weight: 500;"
          href="?pagina=sair">
          <i class="bi bi-box-arrow-right me-1"></i> logout
        </a>
      </div>


    </ul>


    <?php
    switch (@$_REQUEST['pagina']) {
      case 'cadastrar':
        include('estoque/formCadastrar.php');
        break;
      case 'venda':
        include('venda/vendaCadastrar.php');
        break;
      case 'editar':
        include('estoque/formEditar.php');
        break;
      case 'editarV':
        include('venda/vendEditar.php');
        break;
      case 'listar':
        include('estoque/listar.php');
        break;
      case 'sair':
        include('auth/sair.php');
        break;
      default:
        include("home.php");
    }
    ?>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
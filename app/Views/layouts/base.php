<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="home">Livraria Estrela Azul</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="usuariosMenu" role="button" data-bs-toggle="dropdown">Usuários</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/usuarios/inserir">Cadastrar Usuário</a></li>
            <li><a class="dropdown-item" href="/usuarios">Listar Usuários</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="livrosMenu" role="button" data-bs-toggle="dropdown">Livros</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/produtos/inserir">Cadastrar Livro</a></li>
            <li><a class="dropdown-item" href="/produtos">Listar Livros</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="dashboard-container">
  <div class="container mt-5">
    <?= $content ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

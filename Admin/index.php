<!-- AUTOR: ARLINDO LAZARO CAU JUNIOR -->
<?php
include_once 'reparticoes/total_usuarios.php';
include_once 'reparticoes/total_comentarios.php';
include_once 'reparticoes/total_posts.php';
include_once 'reparticoes/total_categorias.php';
include_once 'reparticoes/total_mensagens.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Moda Masculina</title>
  <link rel="stylesheet" href="icons/css/all.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css" integrity="sha384-DNOHZ68U8hZfKXOrtjWvjxusGo9WQnrNx2sqG0tfsghAvtVlRW3tvkXWZh58N9jp" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>

<body>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark p-0">
    <div class="container">
      <a href="index.php" class="navbar-brand">Moda Masculina</a>
      <button class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="navbarCollapse" class="collapse navbar-collapse">
        <ul class="navbar-nav">
          <li class="nav-item px-2">
            <a href="postagens/posts.php" class="nav-link">Posts</a>
          </li>
          <li class="nav-item px-2">
            <a href="categorias/categorias.php" class="nav-link">Categorias</a>
          </li>
          <li class="nav-item px-2">
            <a href="comentario/comentarios.php" class="nav-link">Comentários</a>
          </li>
          <li class="nav-item px-2">
            <a href="users/usuarios.php" class="nav-link">Usuários</a>
          </li>
          <li class="nav-item px-2">
            <a href="mensagens/mensagens.php" class="nav-link">Mensagens</a>
          </li>
        </ul>

        <ul class="navbar-nav ml-auto">
          <li class="nav-item dropdown mr-3">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
              <i class="fas fa-user"></i> Seja Bem-vindo Admin
            </a>
            <div class="dropdown-menu">
              <a href="perfil.php" class="dropdown-item">
                <i class="fas fa-user-circle"></i> Perfil
              </a>
              <a href="configuracoes.php" class="dropdown-item">
                <i class="fas fa-cog"></i> Configurações
              </a>
            </div>
          </li>
          <li class="nav-item">
            <a href="../login.php" class="nav-link">
              <i class="fas fa-user-times"></i> Logout
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <header id="#" class="text-white bg-primary py-2">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h1><i class="fas fa-chart-pie"></i> Dashboard</h1>
        </div>
      </div>
    </div>
  </header>
  <br>
  <br>
  <main id="#">
    <div class="container">
      <div class="row">
        <div class="col-md-3">
          <div class="card text-center text-white bg-info mb-3">
            <div class="card-body">
              <h3>Posts</h3>
              <h4 class="display-4">
                <i class="fas fa-edit"></i> <?php echo $total_posts ?>
              </h4>
              <a href="postagens/posts.php" class="btn btn-sm btn-outline-light">Ver Todos</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center text-white bg-danger mb-3">
            <div class="card-body">
              <h3>Categorias</h3>
              <h4 class="display-4">
                <i class="fas fa-heart"></i> <?php echo $total_categorias; ?>
              </h4>
              <a href="categorias/categorias.php" class="btn btn-sm btn-outline-light">Ver Todos</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center text-white bg-success mb-3">
            <div class="card-body">
              <h3>Comentários</h3>
              <h4 class="display-4">
                <i class="fas fa-comments"></i> <?php echo $total_comentarios ?>
              </h4>
              <a href="Comentario/comentarios.php" class="btn btn-sm btn-outline-light">Ver Todos</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center text-white bg-warning mb-3">
            <div class="card-body">
              <h3>Usuários</h3>
              <h4 class="display-4">
                <i class="fas fa-users"></i> <?php echo $total_usuarios; ?>
              </h4>
              <a href="Users/usuarios.php" class="btn btn-sm btn-outline-light">Ver Todos</a>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center text-white bg-secondary mb-3">
            <div class="card-body">
              <h3>Mensagens</h3>
              <h4 class="display-4">
                <i class="fas fa-envelope"></i> <?php echo $total_mensagens ?>
              </h4>
              <a href="mensagens/mensagens.php" class="btn btn-sm btn-outline-light">Ver Todos</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>
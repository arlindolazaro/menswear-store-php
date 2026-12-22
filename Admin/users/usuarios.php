<?php
include_once '../reparticoes/organizacao_usuarios.php';
include_once 'inserir_usuarios.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuários Moda Masculina</title>
  <link rel="stylesheet" href="../icons/css/all.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css" integrity="sha384-DNOHZ68U8hZfKXOrtjWvjxusGo9WQnrNx2sqG0tfsghAvtVlRW3tvkXWZh58N9jp" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>

<body>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark p-0">
    <div class="container">
      <a href="../index.php" class="navbar-brand">Moda Masculina</a>
      <button class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="navbarCollapse" class="collapse navbar-collapse">
        <ul class="navbar-nav">
          <li class="nav-item px-2">
            <a href="../postagens/posts.php" class="nav-link">Posts</a>
          </li>
          <li class="nav-item px-2">
            <a href="../categorias/categorias.php" class="nav-link">Categorias</a>
          </li>
          <li class="nav-item px-2">
            <a href="../comentario/comentarios.php" class="nav-link">Comentários</a>
          </li>
          <li class="nav-item px-2">
            <a href="usuarios.php" class="nav-link active">Usuários</a>
          </li>
          <li class="nav-item px-2">
            <a href="../mensagens/mensagens.php" class="nav-link">Mensagens</a>
          </li>
        </ul>

        <ul class="navbar-nav ml-auto">
          <li class="nav-item dropdown mr-3">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
              <i class="fas fa-user"></i> Seja Bem-vindo Admin
            </a>
            <div class="dropdown-menu">
              <a href="../perfil.php" class="dropdown-item">
                <i class="fas fa-user-circle"></i> Perfil
              </a>
              <a href="../configuracoes.php" class="dropdown-item">
                <i class="fas fa-cog"></i> Configurações
              </a>
            </div>
          </li>
          <li class="nav-item">
            <a href="/Projeto Final/login.php" class="nav-link">
              <i class="fas fa-user-times"></i> Logout
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <header id="#" class="text-white bg-warning py-2">
    <div class="container">
      <div class="row">
        <div class="col-sm-6">
          <h1><i class="fas fa-users"></i> Usuários</h1>
        </div>
      </div>
    </div>
  </header>

  <section id="#" class="bg-light mb-4 py-4">
    <div class="container">
      <div class="row">
        <div class="col-md-3" style="margin-bottom: 10px;">
          <a href="../index.php" class="btn btn-block btn-light">
            <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
          </a>
        </div>
        <div class="col-md-3" style="margin-bottom: 10px;">
          <a href="#" class="btn btn-block btn-warning" data-toggle="modal" data-target="#addUserModal">
            <i class="fas fa-plus"></i> Adicionar Usuário
          </a>
        </div>
        <div class="col-md-3" style="margin-bottom: 10px;">
          <form method="post" onsubmit="return confirm('Tem certeza que deseja limpar todos os usuários?');" action="limpar_todos.php">
            <button type="submit" class="btn btn-block btn-danger" name="confirm_deletar">
              <i class="fas fa-trash"></i> Limpar Todos Usuários
            </button>
          </form>
        </div>
        <!-- SERIA UM OPCAO COLOCAR ESSA BARRA PROFESSOR, MAS NAO CONSEGUI -->
        <!-- <div class="col-sm-6 ml-auto">
          <div class="input-group">
            <input type="text" class="form-control" placeholder="Pesquisar Usuários..." />
            <div class="input-group-append">
              <button class="btn btn-warning">Pesquisar</button>
            </div>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <main id="#">
    <div class="container">
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-header">
              <h4>Nossos Usuários</h4>
            </div>
            <div class="table-responsive">
              <table class="table table-striped">
                <thead class="thead-dark">
                  <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Info</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($usuarios as $usuario) : ?>
                    <tr>
                      <td><?php echo $usuario['id']; ?></td>
                      <td><?php echo $usuario['nome']; ?></td>
                      <td><?php echo $usuario['email']; ?></td>
                      <td>
                        <a href="detalhes_usuario.php?id=<?php echo $usuario['id']; ?>" class="btn btn-secondary">
                          <i class="fas fa-angle-double-right"></i> Mais Detalhes
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

          </div>
          <br>
          <!-- Paginação -->
          <nav>
            <ul class="pagination justify-content-center">
              <li class="page-item <?php echo ($pagina_atual == 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo ($pagina_atual - 1); ?>">Anterior</a>
              </li>
              <?php for ($pagina = 1; $pagina <= $total_paginas; $pagina++) : ?>
                <li class="page-item <?php echo ($pagina == $pagina_atual) ? 'active' : ''; ?>">
                  <a class="page-link" href="?page=<?php echo $pagina; ?>"><?php echo $pagina; ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?php echo ($pagina_atual == $total_paginas) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?page=<?php echo ($pagina_atual + 1); ?>">Próxima</a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </main>
  <!--MODAL -->
  <div id="addUserModal" class="modal fade">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Adicionar Usuário</h5>
          <button class="close" data-dismiss="modal">
            <span class="text-white">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <div class="form-group">
              <label for="nome">Nome</label>
              <input type="text" class="form-control" name="nome" id="nome" />
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" class="form-control" name="email" id="email" />
            </div>
            <div class="form-group">
              <label for="senha">Senha</label>
              <input type="password" class="form-control" name="senha" id="senha" />
            </div>
            <div class="form-group">
              <label for="tipo">Tipo</label>
              <select name="tipo" id="tipo" class="form-control">
                <option value="user">Usuário</option>
                <option value="admin">Administrador</option>
              </select>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Salvar Usuário</button>
              <button class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <br><br><br>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>
<!-- BOM NESSA PARTE QUIS CRIAR UM EXEMPLO DE COMO SERIA CASO O ADMIN ESTIVESSE AUTENTICADO
    MAS O MEU DASBOARD/BLOG NAO TEM ESSAS FUNCIONALIDADE, SIMPLESMENTE SO FAZ LOGIN/CADASTRO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Moda Masculina</title>
    <link rel="stylesheet" href="icons/css/all.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css" integrity="sha384-DNOHZ68U8hZfKXOrtjWvjxusGo9WQnrNx2sqG0tfsghAvtVlRW3tvkXWZh58N9jp" crossorigin="anonymous">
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

    <header id="#" class="py-2 bg-primary text-white">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h1>
                        <i class="fas fa-user"></i> Perfil
                    </h1>
                </div>
            </div>
        </div>
    </header>

    <section id="#" class="py-4 mb-4 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="index.php" class="btn btn-light btn-block">
                        <i class="fas fa-arrow-left"></i> Voltar para o Dashboard
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="#" class="btn btn-dark btn-block">
                        <i class="fas fa-lock"></i> Alterar Senha
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="#" class="btn btn-danger btn-block">
                        <i class="fas fa-trash"></i> Deletar Conta
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="#">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h4>Meu Perfil</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>Email:</strong></p>
                            <p><strong>Nome:</strong></p>
                            <p><strong>Idade:</strong></p>
                            <p><strong>Morada:</strong></p>
                            <p><strong>Contacto:</strong></p>
                            <p><strong>Profissão:</strong></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <h3>Seu Avatar</h3>
                    <img src="../Images/avatar.png" class="d-block img-fluid mb-3" alt="Avatar">
                    <button class="btn btn-primary btn-block">Alterar Imagem</button>
                    <button class="btn btn-danger btn-block">Deletar Imagem</button>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</body>

</html>

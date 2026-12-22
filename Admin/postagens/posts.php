<?php
include_once '../reparticoes/organizacao_posts.php';
include_once 'adicionar_post.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Moda Masculina</title>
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
                        <a href="posts.php" class="nav-link active">Posts</a>
                    </li>
                    <li class="nav-item px-2">
                        <a href="../categorias/categorias.php" class="nav-link">Categorias</a>
                    </li>
                    <li class="nav-item px-2">
                        <a href="../comentario/comentarios.php" class="nav-link">Comentários</a>
                    </li>
                    <li class="nav-item px-2">
                        <a href="../users/usuarios.php" class="nav-link">Usuários</a>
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

    <header id="#" class="text-white bg-info py-2">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h1><i class="fas fa-heart"></i> Posts</h1>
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
                    <a href="#" class="btn btn-block btn-secondary" data-toggle="modal" data-target="#addPostModal">
                        <i class="fas fa-plus"></i> Adicionar Post
                    </a>
                </div>
                <div class="col-md-3" style="margin-bottom: 10px;">
                    <form method="post" onsubmit="return confirm('Tem certeza que deseja limpar todos os posts?');" action="limpar_todos.php">
                        <button type="submit" class="btn btn-block btn-dark" name="confirm_deletar">
                            <i class="fas fa-trash"></i> Limpar Todos Posts
                        </button>
                    </form>
                </div>
                <!-- <div class="col-sm-6 ml-auto">
                    <form method="post" action="pesquisar_post.php">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Pesquisar Posts..." name="search">
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Pesquisar</button>
                            </div>
                        </div>
                    </form>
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
                            <h4>Nossos Posts</h4>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Título</th>
                                        <th>Autor</th>
                                        <th>Conteúdo</th>
                                        <th>Data de Publicação</th>
                                        <th>Info</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($posts as $post) : ?>
                                        <tr>
                                            <td><?php echo $post['id']; ?></td>
                                            <td><?php echo $post['titulo']; ?></td>
                                            <td><?php echo $post['nome_autor']; ?></td>
                                            <td><?php echo $post['conteudo']; ?></td>
                                            <td><?php echo $post['data_publicacao']; ?></td>
                                            <td>
                                                <a href="detalhes_post.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary">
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

    <div id="addPostModal" class="modal fade">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title">Adicionar Post</h5>
                    <button class="close" data-dismiss="modal">
                        <span class="text-white">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="titulo">Título do Post</label>
                            <input type="text" class="form-control" name="titulo" id="titulo" />
                        </div>
                        <div class="form-group">
                            <label for="autor">Autor</label>
                            <input type="text" class="form-control" name="autor" id="autor" />
                        </div>
                        <div class="form-group">
                            <label for="conteudo">Conteúdo</label>
                            <textarea name="conteudo" id="conteudo" class="form-control" placeholder="Escreva aqui..."></textarea>
                        </div>
                        <div class="form-group">
                            <label for="imagem">Imagem</label>
                            <input type="file" class="form-control-file" name="imagem" id="imagem" />
                        </div>
                        <div class="form-group">
                            <label for="categoria">Categoria</label>
                            <select name="categoria" id="categoria" class="form-control">
                                <?php
                                require_once 'conexao_postagens.php';
                                $sql = "SELECT * FROM categorias";
                                $resultado = $conn->query($sql);

                                if ($resultado->num_rows > 0) {
                                    while ($row = $resultado->fetch_assoc()) {
                                        echo '<option value="' . $row['id'] . '">' . $row['nome_categoria'] . '</option>';
                                    }
                                } else {
                                    echo '<option value="">Nenhuma categoria encontrada</option>';
                                }

                                $conn->close();
                                ?>
                            </select>

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-dark"><i class="fas fa-save"></i> Salvar Post</button>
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
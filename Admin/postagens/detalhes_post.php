<?php
include_once '../data/conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "SELECT * FROM posts WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        // Consulta para recuperar o nome da categoria
        $query_categoria = "SELECT nome_categoria FROM categorias WHERE id = :categoria_id";
        $stmt_categoria = $conn->prepare($query_categoria);
        $stmt_categoria->bindParam(':categoria_id', $post['categoria_id'], PDO::PARAM_INT);
        $stmt_categoria->execute();
        $categoria = $stmt_categoria->fetchColumn();
    } catch (PDOException $e) {
        echo "Falha na conexão: " . $e->getMessage();
        exit;
    }
} else {
    echo "ID do post não fornecido.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes Post</title>
    <link rel="stylesheet" href="../icons/css/all.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css" integrity="sha384-DNOHZ68U8hZfKXOrtjWvjxusGo9WQnrNx2sqG0tfsghAvtVlRW3tvkXWZh58N9jp" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                <div class="col-md-6">
                    <h1><i class="fas fa-folder"></i> Detalhes Posts</h1>
                </div>
            </div>
        </div>
    </header>

    <section id="#" class="bg-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <?php if ($post) : ?>
                        <div class="card">
                            <div class="card-header">
                                <h4><?php echo $post['titulo']; ?></h4>
                            </div>
                            <div class="card-body">
                                <p><strong>ID:</strong> <?php echo $post['id']; ?></p>
                                <p><strong>Autor:</strong> <?php echo $post['nome_autor']; ?></p>
                                <p><strong>Título:</strong> <?php echo $post['titulo']; ?></p>
                                <p><strong>Conteúdo:</strong> <?php echo $post['conteudo']; ?></p>
                                <p><strong>Imagem:</strong> <?php echo $post['imagem']; ?></p>
                                <p><strong>Categoria:</strong> <?php echo $post['categoria']; ?></p>
                                <p><strong>Data de Publicação:</strong> <?php echo $post['data_publicacao']; ?></p>
                                <a href="editar_post.php?id=<?php echo $post['id']; ?>" class="btn btn-primary">Editar</a>
                                <form action="apagar_post.php" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja apagar este post?');">Apagar</button>
                                </form>
                                <a href="posts.php" class="btn btn-dark"><i class="fa-solid fa-list"></i> Ver todos</a>
                            </div>
                        </div>
                    <?php else : ?>
                        <p>Post não encontrado.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</body>

</html>

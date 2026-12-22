<?php
include_once '../data/conexao.php';

if (!isset($_GET['id'])) {
    echo "ID do post não fornecido.";
    exit;
}

$id = $_GET['id'];

try {
    $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->bindParam(1, $id, PDO::PARAM_INT);
    $stmt->execute();
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt_categorias = $conn->prepare("SELECT * FROM categorias");
    $stmt_categorias->execute();
    $categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Falha na conexão: " . $e->getMessage();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt_update = $conn->prepare("UPDATE posts SET titulo = ?, conteudo = ?, imagem = ?, categoria = ? WHERE id = ?");
        $stmt_update->bindParam(1, $_POST['titulo']);
        $stmt_update->bindParam(2, $_POST['conteudo']);
        $stmt_update->bindParam(3, $_POST['imagem']);
        $stmt_update->bindParam(4, $_POST['categoria']);
        $stmt_update->bindParam(5, $id, PDO::PARAM_INT);

        if ($stmt_update->execute()) {
            header("Location: detalhes_post.php?id=" . $id);
            exit;
        } else {
            echo "Erro ao atualizar o post.";
        }
    } catch (PDOException $e) {
        echo "Erro: " . $e->getMessage();
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Post</title>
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
                    <h1><i class="fas fa-folder"></i> Editar Post</h1>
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
                                <form action="editar_post.php?id=<?php echo $post['id']; ?>" method="POST">
                                    <div class="form-group">
                                        <label for="titulo">Título</label>
                                        <input type="text" name="titulo" class="form-control" value="<?php echo $post['titulo']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="conteudo">Conteúdo</label>
                                        <textarea name="conteudo" class="form-control" rows="5" required><?php echo $post['conteudo']; ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="imagem">Imagem</label>
                                        <input type="text" name="imagem" class="form-control" value="<?php echo $post['imagem']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="categoria">Categoria</label>
                                        <select name="categoria" class="form-control" required>
                                            <?php foreach ($categorias as $categoria) : ?>
                                                <option value="<?php echo $categoria['nome_categoria']; ?>" <?php if ($categoria['nome_categoria'] == $post['categoria']) echo 'selecionado'; ?>>
                                                    <?php echo $categoria['nome_categoria']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Alterações</button>
                                    <a href="detalhes_post.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary">Cancelar</a>
                                </form>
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
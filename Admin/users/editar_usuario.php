<?php
include_once '../data/conexao.php';

$message = "";
$messageType = "";

if (!isset($_GET['id'])) {
    $message = "ID do usuário não fornecido.";
    $messageType = "error";
    exit;
}

$id = $_GET['id'];

try {
    $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $tipo = $_POST['tipo'];

        if (!empty($senha)) {
            $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ?, tipo = ? WHERE id = ?");
            $stmt->bindParam(3, $senha);
        } else {
            $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, tipo = ? WHERE id = ?");
        }

        $stmt->bindParam(1, $nome);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(!empty($senha) ? 4 : 3, $tipo);
        $stmt->bindParam(!empty($senha) ? 5 : 4, $id, PDO::PARAM_INT);
        $stmt->execute();

        $message = "Usuário atualizado com sucesso!";
        $messageType = "successo!";
    }

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->bindParam(1, $id, PDO::PARAM_INT);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Falha na conexão: " . $e->getMessage();
    $messageType = "error";
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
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
                <div class="col-md-6">
                    <h1><i class="fas fa-users"></i> Editar Usuário</h1>
                </div>
            </div>
        </div>
    </header>

    <section id="#" class="bg-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <?php if ($usuario) : ?>
                        <form action="" method="POST">
                            <div class="form-group">
                                <label for="nome">Nome</label>
                                <input type="text" name="nome" id="nome" class="form-control" value="<?php echo $usuario['nome']; ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="<?php echo $usuario['email']; ?>">
                            </div>
                            <div class="form-group">
                                <label for="senha">Senha</label>
                                <input type="password" name="senha" id="senha" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="tipo">Tipo</label>
                                <select name="tipo" id="tipo" class="form-control">
                                    <option value="user" <?php if ($usuario['tipo'] == 'user') echo 'selected'; ?>>Usuário</option>
                                    <option value="admin" <?php if ($usuario['tipo'] == 'admin') echo 'selected'; ?>>Administrador</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
                        </form>
                    <?php else : ?>
                        <p>Usuário não encontrado.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL -->
    <div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="messageModalLabel">Mensagem</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $message; ?>
                </div>
                <div class="modal-footer">
                    <a type="button" class="btn btn-success" href="detalhes_usuario.php?id=<?php echo $id; ?>">Voltar</a>
                </div>

            </div>
        </div>
    </div>

    <?php if ($message) : ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                $('#messageModal').modal('show');
            });
        </script>
    <?php endif; ?>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>
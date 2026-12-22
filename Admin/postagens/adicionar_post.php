<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $dbname = "db_blog";

    $conn = new mysqli($servidor, $usuario, $senha, $dbname);

    if ($conn->connect_error) {
        die("Erro de conexão: " . $conn->connect_error);
    }

    $campos = ['titulo', 'autor', 'conteudo', 'categoria'];
    $faltando = array_filter($campos, function ($campo) {
        return !isset($_POST[$campo]);
    });

    if (!empty($faltando)) {
        echo "<script>alert('Por favor, preencha todos os campos do formulário.'); window.location.href = 'posts.php';</script>";
    } else {
        $titulo = $_POST['titulo'];
        $nome_autor = $_POST['autor'];
        $conteudo = $_POST['conteudo'];
        $categoria = $_POST['categoria'];

        $stmt_categoria = $conn->prepare("SELECT nome_categoria FROM categorias WHERE id = ?");
        $stmt_categoria->bind_param("i", $categoria);
        $stmt_categoria->execute();
        $resultado_categoria = $stmt_categoria->get_result();

        if ($resultado_categoria->num_rows > 0) {
            $nome_categoria = $resultado_categoria->fetch_assoc()['nome_categoria'];

            if ($_FILES['imagem']['error'] === 0) {
                $imagem = $_FILES['imagem']['name'];
                $diretorio_imagem = "uploads/" . basename($imagem);

                if (move_uploaded_file($_FILES['imagem']['tmp_name'], $diretorio_imagem)) {
                    $stmt = $conn->prepare("INSERT INTO posts (nome_autor, titulo, conteudo, imagem, data_publicacao, categoria) VALUES (?, ?, ?, ?, NOW(), ?)");
                    $stmt->bind_param("sssss", $nome_autor, $titulo, $conteudo, $imagem, $nome_categoria);

                    if ($stmt->execute()) {
                        $mensagem = "Novo post criado com sucesso";
                    } else {
                        $mensagem = "Erro: " . $conn->error;
                    }

                    echo "<script>alert('$mensagem'); window.location.href = 'posts.php';</script>";
                } else {
                    echo "<script>alert('Falha ao fazer upload da imagem.'); window.location.href = 'posts.php';</script>";
                }
            } else {
                echo "<script>alert('Erro ao fazer upload da imagem: " . $_FILES['imagem']['error'] . "'); window.location.href = 'posts.php';</script>";
            }
        } else {
            echo "<script>alert('Categoria não encontrada.'); window.location.href = 'posts.php';</script>";
        }
    }

    $conn->close();
}

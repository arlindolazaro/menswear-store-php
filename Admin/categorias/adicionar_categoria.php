<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$dbname = "db_blog";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nome_categoria'], $_POST['descricao'])) {
        $nome_categoria = $_POST['nome_categoria'];
        $descricao = $_POST['descricao'];
        $data_criacao = date('Y-m-d H:i:s'); // Obtém a data atual

        try {
            $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("INSERT INTO categorias (nome_categoria, descricao, data_criacao) VALUES (?, ?, ?)");
            $stmt->bindParam(1, $nome_categoria);
            $stmt->bindParam(2, $descricao);
            $stmt->bindParam(3, $data_criacao);

            if ($stmt->execute()) {
                echo "<script>alert('Categoria adicionada com sucesso!');</script>";
                header("Location: categorias.php");
                exit;
            } else {
                echo "<script>alert('Erro ao adicionar categoria');</script>";
            }
        } catch (PDOException $e) {
            echo "<script>alert('Erro ao conectar: " . $e->getMessage() . "');</script>";
        }
        $conn = null;
    }
}

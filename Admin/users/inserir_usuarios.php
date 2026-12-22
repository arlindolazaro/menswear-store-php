<?php
$servidor = "localhost";
$usuario_bd = "root";
$senha_bd = "";
$dbname = "db_blog";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nome'], $_POST['email'], $_POST['senha'], $_POST['tipo'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha_usuario = $_POST['senha'];
        $tipo = $_POST['tipo'];

        try {
            $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario_bd, $senha_bd);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
            $stmt->bindParam(1, $nome);
            $stmt->bindParam(2, $email);
            $stmt->bindParam(3, $senha_usuario);
            $stmt->bindParam(4, $tipo);

            if ($stmt->execute()) {
                echo "<script>alert('Usuário adicionado com sucesso!');</script>";
                header("Location: usuarios.php");
                exit;
            } else {
                echo "<script>alert('Erro ao adicionar usuário');</script>";
            }
        } catch (PDOException $e) {
            echo "<script>alert('Erro ao conectar: " . $e->getMessage() . "');</script>";
        }
        $conn = null;
    }
}

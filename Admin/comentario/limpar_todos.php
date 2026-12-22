<?php
include_once '../data/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_deletar'])) {
    try {
        $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "DELETE FROM comentarios";
        $stmt = $conn->prepare($query);
        $stmt->execute();

        header("Location: comentarios.php?mensagem=Todos os comentários foram apagados com sucesso");
        exit;
    } catch (PDOException $e) {
        echo "Falha na conexão: " . $e->getMessage();
        exit;
    }
}

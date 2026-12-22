<?php
include_once '../data/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_deletar'])) {
    try {
        $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "DELETE FROM categorias";
        $stmt = $conn->prepare($query);
        $stmt->execute();

        header("Location: categorias.php?mensagem=Todas as categorias foram apagadas com sucesso");
        exit;
    } catch (PDOException $e) {
        echo "Falha na conexão: " . $e->getMessage();
        exit;
    }
}

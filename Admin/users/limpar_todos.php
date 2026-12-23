<?php
require_once __DIR__ . '/../../Config/admin_auth.php';
include_once '../data/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_deletar'])) {
    try {
        $conn = getDbConnection();
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "DELETE FROM usuarios";
        $stmt = $conn->prepare($query);
        $stmt->execute();

        header("Location: usuarios.php?mensagem=Todos os usuários foram apagados com sucesso");
        exit;
    } catch (PDOException $e) {
        echo "Falha na conexão: " . $e->getMessage();
        exit;
    }
}

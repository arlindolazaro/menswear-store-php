<?php
require_once __DIR__ . '/../../Config/admin_auth.php';
include_once '../data/conexao.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $conn = getDbConnection();
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "DELETE FROM categorias WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: categorias.php?mensagem=Categoria apagada com sucesso");
        exit;
    } catch (PDOException $e) {
        echo "Falha na conexão: " . $e->getMessage();
        exit;
    }
} else {
    echo "ID do usuário não fornecido.";
    exit;
}

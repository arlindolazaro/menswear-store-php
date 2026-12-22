<?php
include_once '../data/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_deletar'])) {
    try {
        $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "DELETE FROM tabela_contacto";
        $stmt = $conn->prepare($query);
        $stmt->execute();

        header("Location: mensagens.php?mensagem=Todas as mensagens foram apagadas com sucesso");
        exit;
    } catch (PDOException $e) {
        echo "Falha na conexão: " . $e->getMessage();
        exit;
    }
}

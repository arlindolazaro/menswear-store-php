<?php
include_once 'data/conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $assunto = $_POST['assunto'];
    $mensagem = $_POST['mensagem'];

    $nome = trim($nome);
    $assunto = trim($assunto);
    $mensagem = trim($mensagem);

    $nome = filter_var($nome, FILTER_UNSAFE_RAW);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $assunto = filter_var($assunto, FILTER_UNSAFE_RAW);
    $mensagem = filter_var($mensagem, FILTER_UNSAFE_RAW);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $sql = "INSERT INTO tabela_contacto (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$nome, $email, $assunto, $mensagem]);
            header("Location: ../contacto.php");
            exit();
        } catch (PDOException $e) {
            $error_message = "Erro ao enviar a mensagem: " . $e->getMessage();
        }
    } else {
        $error_message = "Email inválido!";
    }
} else {
    $error_message = "Método de solicitação inválido.";
}

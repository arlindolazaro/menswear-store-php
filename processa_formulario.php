<?php

require_once __DIR__ . '/Config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$name = trim((string) ($_POST['nome'] ?? ''));
$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$subject = trim((string) ($_POST['assunto'] ?? ''));
$message = trim((string) ($_POST['mensagem'] ?? ''));

if ($name === '' || !$email || $subject === '' || $message === '') {
    header('Location: contacto.php?error=validation');
    exit;
}

try {
    $connection = getDbConnection();
    $statement = $connection->prepare(
        'INSERT INTO tabela_contacto (nome, email, assunto, mensagem) VALUES (:nome, :email, :assunto, :mensagem)'
    );
    $statement->execute([
        'nome' => $name,
        'email' => $email,
        'assunto' => $subject,
        'mensagem' => $message,
    ]);

    header('Location: contacto.php?sent=1');
    exit;
} catch (PDOException $exception) {
    error_log('Contact form database error: ' . $exception->getMessage());
    header('Location: contacto.php?error=send');
    exit;
}

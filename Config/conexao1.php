<?php

require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$name = trim((string) ($_POST['username'] ?? ''));
$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$confirmation = $_POST['confirm_password'] ?? '';

if ($name === '' || !$email || !is_string($password) || strlen($password) < 8 || !is_string($confirmation) || !hash_equals($password, $confirmation)) {
    http_response_code(422);
    exit('Verifique os dados e confirme a palavra-passe (mínimo de 8 caracteres).');
}

try {
    $connection = getDbConnection();
    $statement = $connection->prepare('INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:nome, :email, :senha, :tipo)');
    $statement->execute([
        'nome' => $name,
        'email' => $email,
        'senha' => password_hash($password, PASSWORD_DEFAULT),
        'tipo' => 'user',
    ]);

    header('Location: ../index.php');
    exit;
} catch (PDOException $exception) {
    error_log('Registration database error: ' . $exception->getMessage());
    http_response_code(409);
    exit('Não foi possível criar a conta. Verifique se o endereço de e-mail já está registado.');
}

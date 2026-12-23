<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';
startSecureSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

$email = filter_input(INPUT_POST, 'loginEmail', FILTER_VALIDATE_EMAIL);
$password = $_POST['loginPassword'] ?? '';
if (!$email || !is_string($password) || $password === '') {
    $_SESSION['error_message'] = 'Seu e-mail ou senha estão incorretos.';
    header('Location: ../login.php');
    exit;
}

try {
    $connection = getDbConnection();
    $statement = $connection->prepare('SELECT id, nome, email, senha, tipo FROM usuarios WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    $isValidPassword = $user && password_verify($password, $user['senha']);
    if ($user && !$isValidPassword && password_get_info($user['senha'])['algoName'] === 'unknown' && hash_equals($user['senha'], $password)) {
        $upgradedHash = password_hash($password, PASSWORD_DEFAULT);
        $upgrade = $connection->prepare('UPDATE usuarios SET senha = :senha WHERE id = :id');
        $upgrade->execute(['senha' => $upgradedHash, 'id' => $user['id']]);
        $isValidPassword = true;
    }

    if (!$user || !$isValidPassword) {
        $_SESSION['error_message'] = 'Seu e-mail ou senha estão incorretos.';
        header('Location: ../login.php');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['logged_in'] = true;
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = $user['nome'];
    $_SESSION['tipo'] = $user['tipo'];

    header('Location: ' . ($user['tipo'] === 'admin' ? '../Admin/index.php' : '../index.php'));
    exit;
} catch (PDOException $exception) {
    error_log('Login database error: ' . $exception->getMessage());
    $_SESSION['error_message'] = 'Não foi possível iniciar sessão. Tente novamente mais tarde.';
    header('Location: ../login.php');
    exit;
}

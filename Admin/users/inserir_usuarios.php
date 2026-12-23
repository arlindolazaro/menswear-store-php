<?php
require_once __DIR__ . '/../../Config/admin_auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nome'], $_POST['email'], $_POST['senha'], $_POST['tipo'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha_usuario = password_hash((string) $_POST['senha'], PASSWORD_DEFAULT);
        $tipo = in_array($_POST['tipo'], ['user', 'admin'], true) ? $_POST['tipo'] : 'user';

        try {
            $conn = getDbConnection();
            $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $senha_usuario, $tipo]);
            header("Location: usuarios.php");
            exit;
        } catch (PDOException $e) {
            error_log('Admin user creation error: ' . $e->getMessage());
            header("Location: usuarios.php?error=user_create");
            exit;
        }
        $conn = null;
    }
}

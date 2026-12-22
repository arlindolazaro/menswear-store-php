<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["loginEmail"]) && isset($_POST["loginPassword"])) {
    $loginEmail = $_POST["loginEmail"];
    $loginPassword = $_POST["loginPassword"];

    try {
        $conn = new PDO("mysql:dbname=db_blog;host=localhost", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM usuarios WHERE email = :email AND senha = :senha";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':email' => $loginEmail, ':senha' => $loginPassword]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION["logged_in"] = true;
            
            // Verificar se é um administrador
            if ($user['tipo'] === 'admin') {
                header("Location: ../Admin/index.php");
            } else {
                header("Location: ../index.php");
            }
            exit();
        } else {
            $_SESSION["error_message"] = "Seu e-mail ou senha estão incorretos.";
            header("Location: ../login.php");
            exit();
        }
    } catch (PDOException $e) {
        echo "Erro: " . $e->getMessage();
    }

    $conn = null;
}
?>

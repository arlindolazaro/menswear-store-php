<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$dbname = "db_blog";

try {
    $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->query("SELECT COUNT(*) AS total_usuarios FROM usuarios");
    $total_usuarios = $stmt->fetchColumn();
} catch (PDOException $e) {
    echo "Falha na conexão: " . $e->getMessage();
    $total_usuarios = 0;
} finally {
    $conn = null; 
}

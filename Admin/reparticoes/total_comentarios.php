<?php
require_once __DIR__ . '/../../Config/admin_auth.php';

try {
    $conn = getDbConnection();
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->query("SELECT COUNT(*) AS total_comentarios FROM comentarios");
    $total_comentarios = $stmt->fetchColumn();
} catch (PDOException $e) {
    echo "Falha na conexão: " . $e->getMessage();
    $total_comentarios = 0;
} finally {
    $conn = null; 
}
?>

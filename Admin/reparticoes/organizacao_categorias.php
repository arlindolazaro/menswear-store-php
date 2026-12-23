<?php
require_once __DIR__ . '/../../Config/admin_auth.php';
include_once '../data/conexao.php';

$resultados_por_pagina = 6;

try {
    $conn = getDbConnection();
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Falha na conexão: " . $e->getMessage();
    exit;
}

$pagina_atual = isset($_GET['page']) ? $_GET['page'] : 1;

$offset = ($pagina_atual - 1) * $resultados_por_pagina;

$query_total = "SELECT COUNT(*) FROM categorias";
$stmt_total = $conn->query($query_total);
$total_categorias = $stmt_total->fetchColumn();

$query = "SELECT * FROM categorias LIMIT :offset, :resultados_por_pagina";
$stmt = $conn->prepare($query);
$stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
$stmt->bindValue(':resultados_por_pagina', (int) $resultados_por_pagina, PDO::PARAM_INT);
$stmt->execute();

$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_paginas = ceil($total_categorias / $resultados_por_pagina);

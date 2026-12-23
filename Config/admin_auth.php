<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';
startSecureSession();

if (($_SESSION['logged_in'] ?? false) !== true || ($_SESSION['tipo'] ?? null) !== 'admin') {
    http_response_code(403);
    exit('Acesso restrito a administradores.');
}

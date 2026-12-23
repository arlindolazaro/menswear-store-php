<?php
require_once __DIR__ . '/../../Config/admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

$title = trim((string) ($_POST['titulo'] ?? ''));
$author = trim((string) ($_POST['autor'] ?? ''));
$content = trim((string) ($_POST['conteudo'] ?? ''));
$categoryId = filter_input(INPUT_POST, 'categoria', FILTER_VALIDATE_INT);
$imageName = '';

if ($title === '' || $author === '' || $content === '' || !$categoryId) {
    header('Location: posts.php?error=invalid_post');
    exit;
}

try {
    $connection = getDbConnection();
    $categoryStatement = $connection->prepare('SELECT nome_categoria FROM categorias WHERE id = :id');
    $categoryStatement->execute(['id' => $categoryId]);
    $categoryName = $categoryStatement->fetchColumn();
    if ($categoryName === false) {
        header('Location: posts.php?error=invalid_category');
        exit;
    }

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = $_FILES['imagem'];
        if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) {
            header('Location: posts.php?error=invalid_image');
            exit;
        }

        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $extensionByMime = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];
        $mimeType = $fileInfo->file($upload['tmp_name']);
        if (!isset($extensionByMime[$mimeType])) {
            header('Location: posts.php?error=invalid_image');
            exit;
        }

        $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            throw new RuntimeException('Não foi possível criar a pasta de uploads.');
        }

        $imageName = bin2hex(random_bytes(16)) . '.' . $extensionByMime[$mimeType];
        if (!move_uploaded_file($upload['tmp_name'], $uploadDirectory . DIRECTORY_SEPARATOR . $imageName)) {
            throw new RuntimeException('Não foi possível guardar a imagem enviada.');
        }
    }

    $statement = $connection->prepare(
        'INSERT INTO posts (nome_autor, titulo, conteudo, imagem, data_publicacao, categoria) VALUES (:autor, :titulo, :conteudo, :imagem, NOW(), :categoria)'
    );
    $statement->execute([
        'autor' => $author,
        'titulo' => $title,
        'conteudo' => $content,
        'imagem' => $imageName,
        'categoria' => $categoryName,
    ]);

    header('Location: posts.php?created=1');
    exit;
} catch (Throwable $exception) {
    error_log('Post creation error: ' . $exception->getMessage());
    header('Location: posts.php?error=post_create');
    exit;
}

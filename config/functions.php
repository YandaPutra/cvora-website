<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function base_url(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if ($dir === '/' || $dir === '\\') {
        return '';
    }
    if (basename($dir) === 'admin') {
        $dir = dirname($dir);
    }
    return rtrim($dir, '/');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(): void
{
    $token = (string) ($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $token)) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }
}

function clean(string $value, int $max = 255): string
{
    return mb_substr(trim($value), 0, $max);
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}

function generate_order_id(PDO $pdo): string
{
    do {
        $id = 'CV-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        $exists = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE order_code = ?');
        $exists->execute([$id]);
    } while ((int) $exists->fetchColumn() > 0);
    return $id;
}

function upload_file(array $file, string $destination, array $allowedTypes, int $maxSize): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gagal mengunggah file.');
    }
    if (($file['size'] ?? 0) > $maxSize) {
        throw new RuntimeException('Ukuran file melebihi batas.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowedTypes, true)) {
        throw new RuntimeException('Tipe file tidak diizinkan.');
    }

    $extensionMap = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];
    $extension = $extensionMap[$mime] ?? '';
    if ($extension === '') {
        throw new RuntimeException('Format file tidak didukung.');
    }

    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], rtrim($destination, '/\\') . DIRECTORY_SEPARATOR . $name)) {
        throw new RuntimeException('File tidak dapat disimpan.');
    }
    return $name;
}

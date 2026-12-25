<?php
declare(strict_types=1);

function payment_storage(string $area): string
{
    if (!in_array($area, ['qris', 'proofs'], true)) {
        throw new InvalidArgumentException('Lokasi penyimpanan tidak valid.');
    }

    $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'private-data' . DIRECTORY_SEPARATOR . 'payments' . DIRECTORY_SEPARATOR . $area;
    if (!is_dir($path) && !mkdir($path, 0750, true) && !is_dir($path)) {
        throw new RuntimeException('Folder penyimpanan pembayaran tidak dapat dibuat.');
    }
    return $path;
}

function payment_settings(PDO $pdo): array
{
    $settings = $pdo->query('SELECT * FROM payment_settings WHERE id=1')->fetch();
    return $settings ?: [
        'id' => 1,
        'qris_file' => null,
        'merchant_name' => '',
        'instructions' => 'Scan QRIS menggunakan aplikasi mobile banking atau e-wallet Anda.',
        'is_active' => 0,
    ];
}

function payment_for_token(PDO $pdo, string $token): ?array
{
    if (!preg_match('/^[a-f0-9]{64}$/i', $token)) {
        return null;
    }

    $stmt = $pdo->prepare(
        "SELECT p.*,o.order_code,o.cv_language,o.cv_type,o.template_price,o.service_price,o.discount_amount,
                o.notes,o.status AS order_status,c.full_name,c.email,c.whatsapp,t.name AS template_name
         FROM payments p
         JOIN orders o ON o.id=p.order_id
         JOIN customers c ON c.id=o.customer_id
         LEFT JOIN templates t ON t.id=o.template_id
         WHERE p.access_token_hash=? LIMIT 1"
    );
    $stmt->execute([hash('sha256', $token)]);
    $payment = $stmt->fetch();
    return $payment ?: null;
}


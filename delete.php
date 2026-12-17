<?php
declare(strict_types=1);

require __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

$rawId = $_POST['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    http_response_code(400);
    exit('ID menu tidak valid.');
}

$deleteStmt = $pdo->prepare('DELETE FROM menu_items WHERE id = :id');
$deleteStmt->execute([':id' => $id]);

if ($deleteStmt->rowCount() === 0) {
    http_response_code(404);
    exit('Data tidak ditemukan');
}

header('Location: index.php', true, 303);
exit;

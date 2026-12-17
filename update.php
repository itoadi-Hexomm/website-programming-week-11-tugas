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

$code = strtoupper(trim((string) ($_POST['code'] ?? '')));
$name = trim((string) ($_POST['name'] ?? ''));
$category = trim((string) ($_POST['category'] ?? ''));
$rawPrice = trim((string) ($_POST['price'] ?? ''));

$price = filter_var($rawPrice, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);

if (
    $code === '' || strlen($code) > 20 ||
    $name === '' || $nameLength > 150 ||
    $category === '' || strlen($category) > 50 ||
    $price === false
) {
    http_response_code(422);
    exit('Validasi gagal: kode, nama (maks. 150 karakter), kategori wajib diisi, dan harga harus berupa angka bulat >= 0.');
}

$checkStmt = $pdo->prepare('SELECT id FROM menu_items WHERE id = :id');
$checkStmt->execute([':id' => $id]);

if (!$checkStmt->fetch()) {
    http_response_code(404);
    exit('Data tidak ditemukan');
}

$updateStmt = $pdo->prepare(
    'UPDATE menu_items
     SET code = :code, name = :name, category = :category, price = :price
     WHERE id = :id'
);
$updateStmt->execute([
    ':code'     => $code,
    ':name'     => $name,
    ':category' => $category,
    ':price'    => $price,
    ':id'       => $id,
]);

header('Location: index.php', true, 303);
exit;

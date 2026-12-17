<?php
declare(strict_types=1);

require __DIR__ . "/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method tidak diizinkan.");
}

$code = strtoupper(trim($_POST["code"] ?? ""));
$name = trim($_POST["name"] ?? "");
$category = trim($_POST["category"] ?? "");
$priceRaw = trim($_POST["price"] ?? "");

if (
    $code === "" || mb_strlen($code) > 20 ||
    $name === "" || mb_strlen($name) > 120 ||
    $category === "" || mb_strlen($category) > 50 ||
    $priceRaw === "" || !ctype_digit($priceRaw) || (int) $priceRaw <= 0
) {
    http_response_code(422);
    exit("Input tidak valid. Periksa kode, nama, kategori, dan harga (> 0).");
}

$price = (int) $priceRaw;

try {
    $stmt = $pdo->prepare(
        "INSERT INTO menu_items (code, name, category, price)
         VALUES (:code, :name, :category, :price)"
    );

    $stmt->execute([
        "code" => $code,
        "name" => $name,
        "category" => $category,
        "price" => $price,
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        http_response_code(409);
        exit("Kode menu sudah terdaftar. Gunakan kode lain.");
    }
    throw $e;
}

header("Location: index.php", true, 303);
exit;

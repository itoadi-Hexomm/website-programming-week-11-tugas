<?php
declare(strict_types=1);

require __DIR__ . '/database.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$rawId = $_GET['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    http_response_code(400);
    exit('ID menu tidak valid.');
}

$stmt = $pdo->prepare('SELECT id, code, name FROM menu_items WHERE id = :id');
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    exit('Data tidak ditemukan');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Hapus Menu</title>
</head>
<body>
  <h1>Konfirmasi Hapus Menu</h1>
  <p>
    Apakah Anda yakin ingin menghapus menu
    <strong><?= e((string) $item['name']) ?></strong>
    (<?= e((string) $item['code']) ?>)?
  </p>

  <form action="delete.php" method="post" style="display:inline;">
    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
    <button type="submit">Ya, hapus</button>
  </form>

  <a href="index.php">Batal</a>
</body>
</html>

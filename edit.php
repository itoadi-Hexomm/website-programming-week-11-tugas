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

$stmt = $pdo->prepare(
    'SELECT id, code, name, category, price FROM menu_items WHERE id = :id'
);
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
  <title>Edit Menu #<?= (int) $item['id'] ?></title>
</head>
<body>
  <h1>Edit Menu Makanan</h1>

  <form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">

    <div>
      <label for="code">Kode Menu</label><br>
      <input
        id="code"
        name="code"
        type="text"
        maxlength="20"
        value="<?= e((string) $item['code']) ?>"
        required
      >
    </div>

    <div>
      <label for="name">Nama Menu</label><br>
      <input
        id="name"
        name="name"
        type="text"
        maxlength="150"
        value="<?= e((string) $item['name']) ?>"
        required
      >
    </div>

    <div>
      <label for="category">Kategori</label><br>
      <input
        id="category"
        name="category"
        type="text"
        maxlength="50"
        value="<?= e((string) $item['category']) ?>"
        required
      >
    </div>

    <div>
      <label for="price">Harga (Rp)</label><br>
      <input
        id="price"
        name="price"
        type="number"
        min="0"
        step="1"
        value="<?= (int) $item['price'] ?>"
        required
      >
    </div>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>

<?php
declare(strict_types=1);

require __DIR__ . "/database.php";

$stmt = $pdo->query(
  "SELECT id, code, name, category, price, created_at
     FROM menu_items
     ORDER BY id DESC"
);

$menuItems = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Daftar Menu Makanan</title>
</head>

<body>
  <h1>Daftar Menu Makanan</h1>

  <form action="create.php" method="post">
    <label for="code">Porsi</label>
    <input id="code" name="code" type="text" maxlength="20" required>

    <label for="name">Nama Menu</label>
    <input id="name" name="name" type="text" maxlength="120" required>

    <label for="category">Kategori</label>
    <input id="category" name="category" type="text" maxlength="50" required>

    <label for="price">Harga (Rp)</label>
    <input id="price" name="price" type="number" min="0" step="1" required>

    <button type="submit">Simpan Menu</button>
  </form>

  <?php if ($menuItems === []): ?>
    <p>Belum ada menu makanan.</p>
  <?php else: ?>
    <?php foreach ($menuItems as $item): ?>
    <?php $id = (int) $item['id']; ?>  
      <article>
        <h2>
          [<?= htmlspecialchars($item["code"], ENT_QUOTES, "UTF-8") ?>]
          <?= htmlspecialchars($item["name"], ENT_QUOTES, "UTF-8") ?>
        </h2>
        <p>Kategori: <?= htmlspecialchars($item["category"], ENT_QUOTES, "UTF-8") ?></p>
        <p>Harga: Rp <?= htmlspecialchars(number_format((int) $item["price"], 0, ",", "."), ENT_QUOTES, "UTF-8") ?></p>
        <small>Dibuat: <?= htmlspecialchars((string) $item['created_at']) ?></small>
        <div>
          <a href="edit.php?id=<?= $id ?>">Edit</a> |
          <a href="confirm-delete.php?id=<?= $id ?>">Hapus</a>
        </div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>

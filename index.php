<?php include __DIR__ . '/includes/header.php'; ?>
<section class="hero">
  <h1><?= htmlspecialchars($siteName) ?></h1>
  <p><?= htmlspecialchars($tagline) ?></p>
  <p><a class="btn" href="menu.php">Lihat Menu</a> <a class="btn btn-alt" href="order.php">Pesan Sekarang</a></p>
</section>
<section>
  <h2>Menu Favorit</h2>
  <div class="grid">
  <?php foreach (array_slice($menuItems, 0, 3) as $item): ?>
    <article class="card">
      <h3><?= htmlspecialchars($item['name']) ?></h3>
      <p><?= htmlspecialchars($item['desc']) ?></p>
      <p class="price"><?= formatRupiah($item['price']) ?></p>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

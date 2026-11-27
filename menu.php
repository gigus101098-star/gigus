<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <h1>Menu <?= htmlspecialchars($siteName) ?></h1>
  <p>Menu di bawah ini adalah menu contoh untuk kerangka awal. Ubah di file config.php sesuai menu asli.</p>
  <div class="grid">
  <?php foreach ($menuItems as $item): ?>
    <article class="card">
      <h2><?= htmlspecialchars($item['name']) ?></h2>
      <p><?= htmlspecialchars($item['desc']) ?></p>
      <p class="price"><?= formatRupiah($item['price']) ?></p>
      <p><a class="btn" href="order.php?item=<?= urlencode($item['name']) ?>">Pesan</a></p>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

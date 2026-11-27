<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <h1>Pesan di <?= htmlspecialchars($siteName) ?></h1>
  <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <div class="card">
      <h2>Pesanan diterima (contoh)</h2>
      <p>Nama: <?= htmlspecialchars($_POST['nama'] ?? '') ?></p>
      <p>Menu: <?= htmlspecialchars($_POST['item'] ?? '') ?></p>
      <p>Jumlah: <?= htmlspecialchars($_POST['qty'] ?? '1') ?></p>
      <p>Catatan: <?= htmlspecialchars($_POST['catatan'] ?? '') ?></p>
      <p>Form ini contoh kerangka penjualan. Sambungkan ke pembayaran / WhatsApp / database sesuai kebutuhan.</p>
    </div>
  <?php else: ?>
  <form method="post" class="order-form">
    <label>Nama <input name="nama" required></label>
    <label>Menu
      <select name="item">
      <?php foreach ($menuItems as $item): ?>
        <option <?= (($_GET['item'] ?? '') === $item['name']) ? 'selected' : '' ?>><?= htmlspecialchars($item['name']) ?></option>
      <?php endforeach; ?>
      </select>
    </label>
    <label>Jumlah <input name="qty" type="number" min="1" value="1" required></label>
    <label>Catatan <textarea name="catatan"></textarea></label>
    <button class="btn" type="submit">Kirim Pesanan</button>
  </form>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

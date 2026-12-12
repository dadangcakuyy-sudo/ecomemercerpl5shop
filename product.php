<?php
require_once __DIR__ . '/includes/functions.php';
$st = db()->prepare('SELECT p.*, c.name AS cat FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=?');
$st->execute([(int)($_GET['id'] ?? 0)]); $p = $st->fetch();
if (!$p) { flash('Produk tidak ditemukan.', 'danger'); redirect('index.php'); }
$title = $p['name'];
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
  <div class="col-md-5"><img class="thumb-lg" src="<?= product_img($p['image']) ?>" alt="<?= e($p['name']) ?>"></div>
  <div class="col-md-7">
    <span class="badge bg-secondary"><?= e($p['cat'] ?? 'Umum') ?></span>
    <h2 class="mt-2"><?= e($p['name']) ?></h2>
    <div class="price fs-3 mb-2"><?= rupiah($p['price']) ?></div>
    <p class="text-muted">Stok: <?= (int)$p['stock'] ?></p>
    <p><?= nl2br(e($p['description'])) ?></p>
    <?php if ($p['stock'] > 0): ?>
    <form method="post" action="<?= url('cart.php') ?>" class="row g-2" style="max-width:320px">
      <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>">
      <div class="col-4"><input type="number" name="qty" value="1" min="1" max="<?= (int)$p['stock'] ?>" class="form-control"></div>
      <div class="col-8"><button class="btn btn-primary w-100"><i class="bi bi-cart-plus"></i> Masukkan Keranjang</button></div>
    </form>
    <?php else: ?><div class="alert alert-secondary">Stok habis.</div><?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

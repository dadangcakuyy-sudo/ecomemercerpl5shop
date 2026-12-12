<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $oid = (int)($_POST['id'] ?? 0);
    $st = db()->prepare("SELECT id FROM orders WHERE id=? AND user_id=? AND status='pending'"); $st->execute([$oid, current_user()['id']]);
    if ($st->fetch()) { set_order_status($oid, 'cancelled'); flash("Pesanan #$oid dibatalkan."); }
    else flash('Pesanan tidak dapat dibatalkan.', 'danger');
    redirect('orders.php');
}
$st = db()->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC'); $st->execute([current_user()['id']]);
$orders = $st->fetchAll();
$itemSt = db()->prepare('SELECT * FROM order_items WHERE order_id=?');
$title = 'Pesanan Saya';
require __DIR__ . '/includes/header.php';
?>
<h3 class="mb-3">Pesanan Saya</h3>
<?php if (!$orders): ?><div class="alert alert-info">Belum ada pesanan.</div><?php endif; ?>
<?php foreach ($orders as $o): $itemSt->execute([$o['id']]); $its = $itemSt->fetchAll(); ?>
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span><strong>#<?= $o['id'] ?></strong> &middot; <?= date('d M Y H:i', strtotime($o['created_at'])) ?></span><?= status_badge($o['status']) ?>
  </div>
  <div class="card-body">
    <?php foreach ($its as $i): ?><div class="d-flex justify-content-between"><span><?= e($i['product_name']) ?> &times; <?= $i['qty'] ?></span><span><?= rupiah($i['price'] * $i['qty']) ?></span></div><?php endforeach; ?>
    <hr><div class="d-flex justify-content-between fw-bold"><span>Total</span><span class="price"><?= rupiah($o['total']) ?></span></div>
    <small class="text-muted d-block mt-2">Dikirim ke: <?= e($o['shipping_name']) ?>, <?= e($o['shipping_address']) ?></small>
    <?php if ($o['status'] === 'pending'): ?>
      <form method="post" class="mt-2" data-confirm="Batalkan pesanan ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $o['id'] ?>"><button class="btn btn-sm btn-outline-danger">Batalkan Pesanan</button></form>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

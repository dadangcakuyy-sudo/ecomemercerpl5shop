<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
if (is_admin()) { flash('Admin tidak dapat berbelanja. Gunakan akun pengguna.', 'warning'); redirect('admin/index.php'); }
$cart = $_SESSION['cart'] ?? [];
if (!$cart) { flash('Keranjang kosong.', 'warning'); redirect('cart.php'); }
$u = db()->prepare('SELECT * FROM users WHERE id=?'); $u->execute([current_user()['id']]); $u = $u->fetch();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $addr = trim($_POST['address'] ?? ''); $note = trim($_POST['note'] ?? '');
    if ($name === '' || $phone === '' || $addr === '') $error = 'Nama, telepon, dan alamat wajib diisi.';
    else {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            $ids = array_keys($cart);
            $st = $pdo->prepare('SELECT * FROM products WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ') FOR UPDATE'); $st->execute($ids);
            $rows = $st->fetchAll(); $total = 0;
            if (count($rows) !== count($ids)) throw new RuntimeException('Ada produk yang sudah tidak tersedia.');
            foreach ($rows as $p) {
                if ($cart[$p['id']] > $p['stock']) throw new RuntimeException('Stok "' . $p['name'] . '" tidak mencukupi (tersisa ' . $p['stock'] . ').');
                $total += $cart[$p['id']] * $p['price'];
            }
            $pdo->prepare('INSERT INTO orders (user_id,total,shipping_name,shipping_phone,shipping_address,note) VALUES (?,?,?,?,?,?)')
                ->execute([$u['id'], $total, $name, $phone, $addr, $note]);
            $oid = (int)$pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO order_items (order_id,product_id,product_name,price,qty) VALUES (?,?,?,?,?)');
            $upd = $pdo->prepare('UPDATE products SET stock=stock-? WHERE id=?');
            foreach ($rows as $p) { $q = $cart[$p['id']]; $ins->execute([$oid, $p['id'], $p['name'], $p['price'], $q]); $upd->execute([$q, $p['id']]); }
            $pdo->commit();
            $_SESSION['cart'] = [];
            flash("Pesanan #$oid berhasil dibuat. Silakan lakukan pembayaran.");
            redirect('orders.php');
        } catch (RuntimeException $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); $error = $ex->getMessage(); }
    }
}
$ids = array_keys($cart); $st = db()->prepare('SELECT * FROM products WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')'); $st->execute($ids);
$items = $st->fetchAll(); $total = 0; foreach ($items as &$i) { $i['qty'] = $cart[$i['id']]; $total += $i['qty'] * $i['price']; } unset($i);
$title = 'Checkout';
require __DIR__ . '/includes/header.php';
?>
<h3 class="mb-3">Checkout</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-md-7">
    <form method="post" class="card card-body"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Nama Penerima</label><input name="name" class="form-control" required value="<?= e($_POST['name'] ?? $u['name']) ?>"></div>
      <div class="mb-3"><label class="form-label">No. Telepon</label><input name="phone" class="form-control" required value="<?= e($_POST['phone'] ?? $u['phone']) ?>"></div>
      <div class="mb-3"><label class="form-label">Alamat Pengiriman</label><textarea name="address" rows="3" class="form-control" required><?= e($_POST['address'] ?? $u['address']) ?></textarea></div>
      <div class="mb-3"><label class="form-label">Catatan (opsional)</label><input name="note" class="form-control" value="<?= e($_POST['note'] ?? '') ?>"></div>
      <button class="btn btn-primary">Buat Pesanan</button>
    </form>
  </div>
  <div class="col-md-5">
    <div class="card"><div class="card-header fw-bold">Ringkasan Pesanan</div>
      <ul class="list-group list-group-flush">
        <?php foreach ($items as $i): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($i['name']) ?> &times; <?= $i['qty'] ?></span><span><?= rupiah($i['qty'] * $i['price']) ?></span></li><?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between fw-bold"><span>Total</span><span class="price"><?= rupiah($total) ?></span></li>
      </ul></div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

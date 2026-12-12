<?php
require_once __DIR__ . '/includes/functions.php';
$_SESSION['cart'] = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0); $qty = max(1, (int)($_POST['qty'] ?? 1));
    if ($action === 'add' || $action === 'update') {
        $st = db()->prepare('SELECT stock FROM products WHERE id=?'); $st->execute([$id]); $stock = $st->fetchColumn();
        if ($stock === false) { flash('Produk tidak ditemukan.', 'danger'); }
        else {
            $new = $action === 'add' ? ($_SESSION['cart'][$id] ?? 0) + $qty : $qty;
            if ($new > $stock) { $new = (int)$stock; flash("Jumlah disesuaikan dengan stok tersedia ($stock).", 'warning'); }
            else flash($action === 'add' ? 'Produk ditambahkan ke keranjang.' : 'Keranjang diperbarui.');
            if ($new > 0) $_SESSION['cart'][$id] = $new; else unset($_SESSION['cart'][$id]);
        }
    } elseif ($action === 'remove') { unset($_SESSION['cart'][$id]); flash('Produk dihapus dari keranjang.'); }
    elseif ($action === 'clear') { $_SESSION['cart'] = []; flash('Keranjang dikosongkan.'); }
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    $back = 'cart.php';
    if ($action === 'add' && $ref && strpos($ref, BASE_URL . '/') !== false) {
        $back = substr($ref, strpos($ref, BASE_URL . '/') + strlen(BASE_URL) + 1);
    }
    redirect($back);
}

$items = []; $total = 0;
if ($_SESSION['cart']) {
    $ids = array_keys($_SESSION['cart']);
    $st = db()->prepare('SELECT * FROM products WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')'); $st->execute($ids);
    foreach ($st->fetchAll() as $p) { $p['qty'] = $_SESSION['cart'][$p['id']]; $p['sub'] = $p['qty'] * $p['price']; $total += $p['sub']; $items[] = $p; }
}
$title = 'Keranjang';
require __DIR__ . '/includes/header.php';
?>
<h3 class="mb-3"><i class="bi bi-cart3"></i> Keranjang Belanja</h3>
<?php if (!$items): ?>
  <div class="alert alert-info">Keranjang masih kosong. <a href="<?= url('index.php') ?>">Mulai belanja</a></div>
<?php else: ?>
<div class="table-responsive"><table class="table align-middle">
  <thead><tr><th>Produk</th><th>Harga</th><th style="width:150px">Jumlah</th><th>Subtotal</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($items as $i): ?>
    <tr>
      <td><img class="thumb-sm me-2" src="<?= product_img($i['image']) ?>"><?= e($i['name']) ?></td>
      <td><?= rupiah($i['price']) ?></td>
      <td>
        <form method="post" class="input-group input-group-sm"><?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $i['id'] ?>">
          <input type="number" name="qty" value="<?= $i['qty'] ?>" min="1" max="<?= $i['stock'] ?>" class="form-control"><button class="btn btn-outline-secondary"><i class="bi bi-check2"></i></button>
        </form>
      </td>
      <td><?= rupiah($i['sub']) ?></td>
      <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= $i['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="price fs-5"><?= rupiah($total) ?></th><th></th></tr></tfoot>
</table></div>
<div class="d-flex justify-content-between">
  <form method="post" data-confirm="Kosongkan keranjang?"><?= csrf_field() ?><input type="hidden" name="action" value="clear"><button class="btn btn-outline-secondary">Kosongkan</button></form>
  <a href="<?= url('checkout.php') ?>" class="btn btn-primary">Checkout <i class="bi bi-arrow-right"></i></a>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

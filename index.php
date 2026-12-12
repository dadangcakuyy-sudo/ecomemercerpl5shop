<?php
$title = 'Beranda';
require_once __DIR__ . '/includes/header.php';
$q = trim($_GET['q'] ?? ''); $cat = (int)($_GET['cat'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1)); $per = 12;
$where = ['1=1']; $params = [];
if ($q !== '') { $where[] = 'p.name LIKE ?'; $params[] = "%$q%"; }
if ($cat) { $where[] = 'p.category_id = ?'; $params[] = $cat; }
$w = implode(' AND ', $where);
$st = db()->prepare("SELECT COUNT(*) FROM products p WHERE $w"); $st->execute($params);
$total = (int)$st->fetchColumn(); $pages = max(1, (int)ceil($total / $per));
$st = db()->prepare("SELECT p.*, c.name AS cat FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE $w ORDER BY p.id DESC LIMIT $per OFFSET " . (($page - 1) * $per));
$st->execute($params); $products = $st->fetchAll();
$cats = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$qs = fn($p) => http_build_query(['q' => $q, 'cat' => $cat, 'page' => $p]);
?>
<div class="row g-3 mb-4">
  <div class="col-md-8">
    <form class="input-group" method="get">
      <input type="hidden" name="cat" value="<?= $cat ?>">
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari produk...">
      <button class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    </form>
  </div>
  <div class="col-md-4">
    <select class="form-select" onchange="location='?cat='+this.value+'&q=<?= urlencode($q) ?>'">
      <option value="0">Semua Kategori</option>
      <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
  </div>
</div>
<?php if (!$products): ?><div class="alert alert-info">Produk tidak ditemukan.</div><?php endif; ?>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
<?php foreach ($products as $p): ?>
  <div class="col">
    <div class="card h-100 product-card">
      <a href="<?= url('product.php?id=' . $p['id']) ?>"><img src="<?= product_img($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>"></a>
      <div class="card-body d-flex flex-column">
        <small class="text-muted"><?= e($p['cat'] ?? 'Umum') ?></small>
        <h6 class="card-title"><a class="text-decoration-none text-dark" href="<?= url('product.php?id=' . $p['id']) ?>"><?= e($p['name']) ?></a></h6>
        <div class="price mb-2"><?= rupiah($p['price']) ?></div>
        <?php if ($p['stock'] > 0): ?>
        <form method="post" action="<?= url('cart.php') ?>" class="mt-auto">
          <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="qty" value="1">
          <button class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-cart-plus"></i> Tambah</button>
        </form>
        <?php else: ?><span class="badge bg-secondary mt-auto">Stok habis</span><?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php if ($pages > 1): ?>
<nav class="mt-4"><ul class="pagination justify-content-center">
<?php for ($i = 1; $i <= $pages; $i++): ?><li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= $qs($i) ?>"><?= $i ?></a></li><?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

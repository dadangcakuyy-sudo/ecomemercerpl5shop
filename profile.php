<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$uid = current_user()['id'];
$st = db()->prepare('SELECT * FROM users WHERE id=?'); $st->execute([$uid]); $u = $st->fetch();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $addr = trim($_POST['address'] ?? '');
    $newp = $_POST['new_password'] ?? '';
    if ($name === '') $error = 'Nama wajib diisi.';
    elseif ($newp !== '' && strlen($newp) < 6) $error = 'Password baru minimal 6 karakter.';
    elseif ($newp !== '' && !password_verify($_POST['old_password'] ?? '', $u['password'])) $error = 'Password lama salah.';
    else {
        db()->prepare('UPDATE users SET name=?, phone=?, address=? WHERE id=?')->execute([$name, $phone, $addr, $uid]);
        if ($newp !== '') db()->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($newp, PASSWORD_DEFAULT), $uid]);
        $_SESSION['user']['name'] = $name;
        flash('Profil berhasil diperbarui.'); redirect('profile.php');
    }
}
$title = 'Profil Saya';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-7">
  <div class="card"><div class="card-body">
    <h4 class="mb-3">Profil Saya</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Email</label><input class="form-control" value="<?= e($u['email']) ?>" disabled></div>
      <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" required value="<?= e($u['name']) ?>"></div>
      <div class="mb-3"><label class="form-label">Telepon</label><input name="phone" class="form-control" value="<?= e($u['phone']) ?>"></div>
      <div class="mb-3"><label class="form-label">Alamat</label><textarea name="address" rows="3" class="form-control"><?= e($u['address']) ?></textarea></div>
      <hr><p class="text-muted small">Isi hanya jika ingin mengganti password.</p>
      <div class="row"><div class="col mb-3"><label class="form-label">Password Lama</label><input type="password" name="old_password" class="form-control"></div>
      <div class="col mb-3"><label class="form-label">Password Baru</label><input type="password" name="new_password" class="form-control"></div></div>
      <button class="btn btn-primary">Simpan</button>
    </form>
  </div></div>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

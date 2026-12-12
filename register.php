<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $phone = trim($_POST['phone'] ?? '');
    $pass = $_POST['password'] ?? ''; $pass2 = $_POST['password2'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Nama dan email valid wajib diisi.';
    elseif (strlen($pass) < 6) $error = 'Password minimal 6 karakter.';
    elseif ($pass !== $pass2) $error = 'Konfirmasi password tidak sama.';
    else {
        $st = db()->prepare('SELECT id FROM users WHERE email=?'); $st->execute([$email]);
        if ($st->fetch()) $error = 'Email sudah terdaftar.';
        else {
            db()->prepare("INSERT INTO users (name,email,password,role,phone) VALUES (?,?,?,'user',?)")->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $phone]);
            flash('Pendaftaran berhasil. Silakan login.'); redirect('login.php');
        }
    }
}
$title = 'Daftar';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h4 class="mb-3 text-center">Daftar Akun</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Nama Lengkap</label><input name="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label">No. Telepon</label><input name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>"></div>
      <div class="row"><div class="col mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
      <div class="col mb-3"><label class="form-label">Ulangi Password</label><input type="password" name="password2" class="form-control" required></div></div>
      <button class="btn btn-primary w-100">Daftar</button>
    </form>
  </div></div>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

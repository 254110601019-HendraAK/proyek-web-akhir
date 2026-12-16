<?php
require_once 'config.php';

if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $cek   = $db->countWhere('users', ['email' => $email]);
    
    if ($cek > 0) {
        $error = "Email sudah terdaftar! Gunakan email lain.";
    } else {
        $simpan = $db->insert('users', [
            'nama'     => $_POST['nama'],
            'email'    => $email,
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'no_wa'    => $_POST['no_wa'],
            'role'     => 'user',
            'poin'     => 0
        ]);

        if ($simpan == 1) {
            echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='index.php';</script>";
            exit;
        } else {
            $error = "Gagal mendaftar, silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Akun - Donasi Literasi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
</head>
<body class="register-page bg-body-secondary">
<div class="register-box">
  <div class="register-logo">
    <a href="index.php"><b>Donasi</b>Literasi</a>
  </div>
  <div class="card">
    <div class="card-body register-card-body">
      <p class="register-box-msg">Daftar sebagai Donatur / Penerima</p>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
      <?php endif; ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
          <div class="input-group-text"><span class="bi bi-person"></span></div>
        </div>
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
          <div class="input-group-text"><span class="bi bi-envelope"></span></div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="no_wa" class="form-control" placeholder="No. WhatsApp (cth: 08123456789)" required>
          <div class="input-group-text"><span class="bi bi-whatsapp"></span></div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
        </div>
        <div class="d-grid gap-2">
          <button type="submit" name="register" class="btn btn-primary">Daftar Sekarang</button>
        </div>
      </form>
      <p class="mt-3 mb-0 text-center">
        Sudah punya akun? <a href="index.php" class="text-center">Login di sini</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
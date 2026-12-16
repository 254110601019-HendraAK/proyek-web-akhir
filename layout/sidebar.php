<?php
// Ambil poin terbaru user dari database jika sedang login
$poin_sekarang = 0;
if (isset($_SESSION['id_user'])) {
    $cek_user = $db->get('users', ['id_user' => $_SESSION['id_user']]);
    if ($cek_user) {
        $poin_sekarang = $cek_user['poin'];
    }
}
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="index.php" class="brand-link">
      <i class="bi bi-book-half text-warning fs-4 me-2"></i>
      <span class="brand-text fw-light">Donasi Literasi</span>
    </a>
  </div>

  <div class="sidebar-wrapper">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex px-3 border-bottom border-secondary">
      <div class="info">
        <span class="d-block text-white fw-bold"><?= htmlspecialchars($_SESSION['nama']); ?></span>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <span class="badge text-bg-danger mt-1"><i class="bi bi-shield-lock-fill"></i> Administrator</span>
        <?php else: ?>
          <span class="badge text-bg-warning mt-1"><i class="bi bi-star-fill"></i> <?= $poin_sekarang; ?> Poin Reward</span>
        <?php endif; ?>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <li class="nav-header">PANEL ADMINISTRATOR</li>
          <li class="nav-item">
            <a href="index.php" class="nav-link <?= $halaman_aktif == 'index.php' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-check2-square"></i>
              <p>Verifikasi Donasi & Poin</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="data_user.php" class="nav-link <?= $halaman_aktif == 'data_user.php' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-people-fill"></i>
              <p>Data Pengguna</p>
            </a>
          </li>
        <?php else: ?>
          <li class="nav-header">MENU DONATUR & PENERIMA</li>
          <li class="nav-item">
            <a href="index.php" class="nav-link <?= $halaman_aktif == 'index.php' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-grid"></i>
              <p>E-Katalog Barang</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="donasi_saya.php" class="nav-link <?= $halaman_aktif == 'donasi_saya.php' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-box-seam"></i>
              <p>Kelola Donasi</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="klaim_saya.php" class="nav-link <?= $halaman_aktif == 'klaim_saya.php' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-bag-check"></i>
              <p>Riwayat Klaim Saya</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="leaderboard.php" class="nav-link <?= $halaman_aktif == 'leaderboard.php' ? 'active' : ''; ?>">
              <i class="nav-icon bi bi-trophy"></i>
              <p>Papan Peringkat Reward</p>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</aside>
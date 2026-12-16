<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../");
    exit;
}
require_once '../config.php';

// Proses Klaim Barang
if (isset($_GET['klaim'])) {
    $id_barang   = $_GET['klaim'];
    $id_penerima = $_SESSION['id_user'];
    $barang      = $db->get('barang_donasi', ['id_barang' => $id_barang]);

    if ($barang) {
        if ($barang['id_donatur'] == $id_penerima) {
            echo "<script>alert('Kamu tidak bisa mengklaim barang donasimu sendiri!'); window.location='index.php';</script>";
            exit;
        }
        if ($barang['status'] == 'tersedia') {
            $db->insert('klaim_donasi', [
                'id_barang'     => $id_barang,
                'id_penerima'   => $id_penerima,
                'tanggal_klaim' => date('Y-m-d H:i:s'),
                'status_klaim'  => 'menunggu'
            ]);
            $db->save('barang_donasi', ['status' => 'dipesan'], ['id_barang' => $id_barang]);

            echo "<script>alert('Berhasil mengajukan klaim! Silakan cek menu Riwayat Klaim Saya untuk menghubungi donatur.'); window.location='klaim_saya.php';</script>";
            exit;
        }
    }
}

$where_clause = "WHERE b.status = 'tersedia'";
if (!empty($_GET['kategori'])) {
    $kat = addslashes($_GET['kategori']);
    $where_clause .= " AND b.kategori = '$kat'";
}
if (!empty($_GET['cari'])) {
    $cari = addslashes($_GET['cari']);
    $where_clause .= " AND (b.judul_barang LIKE '%$cari%' OR b.deskripsi LIKE '%$cari%')";
}

$katalog = $db->sql("SELECT b.*, u.nama AS nama_donatur 
                     FROM barang_donasi b 
                     JOIN users u ON b.id_donatur = u.id_user 
                     $where_clause 
                     ORDER BY b.id_barang DESC");

include '../layout/header.php';
include '../layout/sidebar.php';
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h3 class="mb-0">E-Katalog Donasi Buku & Alat Tulis</h3>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card mb-4">
        <div class="card-body">
          <form action="" method="get" class="row g-2">
            <div class="col-md-5">
              <input type="text" name="cari" class="form-control" placeholder="Cari judul buku atau alat tulis..." value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
            </div>
            <div class="col-md-4">
              <select name="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                <option value="Buku Pelajaran" <?= (isset($_GET['kategori']) && $_GET['kategori'] == 'Buku Pelajaran') ? 'selected' : ''; ?>>Buku Pelajaran</option>
                <option value="Novel/Bacaan" <?= (isset($_GET['kategori']) && $_GET['kategori'] == 'Novel/Bacaan') ? 'selected' : ''; ?>>Novel/Bacaan</option>
                <option value="Alat Tulis" <?= (isset($_GET['kategori']) && $_GET['kategori'] == 'Alat Tulis') ? 'selected' : ''; ?>>Alat Tulis</option>
              </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
              <a href="index.php" class="btn btn-secondary">Reset</a>
            </div>
          </form>
        </div>
      </div>

      <div class="row">
        <?php if (empty($katalog)): ?>
          <div class="col-12">
            <div class="alert alert-info text-center">Belum ada barang donasi yang tersedia saat ini.</div>
          </div>
        <?php else: ?>
          <?php foreach ($katalog as $item): ?>
            <div class="col-md-4 col-sm-6 mb-4">
              <div class="card h-100 shadow-sm">
                <img src="../uploads/<?= htmlspecialchars($item['foto']); ?>" class="card-img-top" alt="Foto Barang" style="height: 220px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                  <div class="mb-2">
                    <span class="badge text-bg-info"><?= $item['kategori']; ?></span>
                    <span class="badge text-bg-success">Tersedia</span>
                  </div>
                  <h5 class="card-title fw-bold"><?= htmlspecialchars($item['judul_barang']); ?></h5>
                  <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars($item['deskripsi']); ?></p>
                  <ul class="list-unstyled small mb-3">
                    <li><strong>Kondisi:</strong> <?= htmlspecialchars($item['kondisi']); ?></li>
                    <li><strong>Donatur:</strong> <?= htmlspecialchars($item['nama_donatur']); ?></li>
                  </ul>
                  
                  <?php if ($_SESSION['id_user'] == $item['id_donatur']): ?>
                    <button class="btn btn-outline-secondary w-100" disabled>Barang Donasi Anda</button>
                  <?php else: ?>
                    <a href="index.php?klaim=<?= $item['id_barang']; ?>" class="btn btn-primary w-100" onclick="return confirm('Ajukan klaim untuk mengambil barang donasi ini?')">
                      <i class="bi bi-hand-index-thumb"></i> Klaim Donasi Ini
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>

<?php include '../layout/footer.php'; ?>
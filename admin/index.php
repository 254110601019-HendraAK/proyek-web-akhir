<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../");
    exit;
}
require_once '../config.php';

// Proses Setujui Klaim & Tambah +10 Poin
if (isset($_GET['setujui'])) {
    $id_klaim = $_GET['setujui'];
    $klaim    = $db->get('klaim_donasi', ['id_klaim' => $id_klaim]);
    
    if ($klaim && $klaim['status_klaim'] == 'menunggu') {
        $barang  = $db->get('barang_donasi', ['id_barang' => $klaim['id_barang']]);
        $donatur = $db->get('users', ['id_user' => $barang['id_donatur']]);

        $db->save('klaim_donasi', ['status_klaim' => 'disetujui'], ['id_klaim' => $id_klaim]);
        $db->save('barang_donasi', ['status' => 'selesai'], ['id_barang' => $klaim['id_barang']]);
        
        $poin_baru = $donatur['poin'] + 10;
        $db->save('users', ['poin' => $poin_baru], ['id_user' => $donatur['id_user']]);

        echo "<script>alert('Klaim disetujui! Donatur (" . addslashes($donatur['nama']) . ") mendapatkan +10 Poin Reward.'); window.location='index.php';</script>";
        exit;
    }
}

// Proses Tolak Klaim
if (isset($_GET['tolak'])) {
    $id_klaim = $_GET['tolak'];
    $klaim    = $db->get('klaim_donasi', ['id_klaim' => $id_klaim]);
    
    if ($klaim && $klaim['status_klaim'] == 'menunggu') {
        $db->save('klaim_donasi', ['status_klaim' => 'ditolak'], ['id_klaim' => $id_klaim]);
        $db->save('barang_donasi', ['status' => 'tersedia'], ['id_barang' => $klaim['id_barang']]);

        echo "<script>alert('Klaim ditolak. Barang dikembalikan ke E-Katalog.'); window.location='index.php';</script>";
        exit;
    }
}

$daftar_klaim = $db->sql("SELECT k.*, b.judul_barang, u_donatur.nama AS nama_donatur, u_penerima.nama AS nama_penerima 
                          FROM klaim_donasi k 
                          JOIN barang_donasi b ON k.id_barang = b.id_barang 
                          JOIN users u_donatur ON b.id_donatur = u_donatur.id_user 
                          JOIN users u_penerima ON k.id_penerima = u_penerima.id_user 
                          ORDER BY k.id_klaim DESC");

include '../layout/header.php';
include '../layout/sidebar.php';
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h3 class="mb-0">Verifikasi Transaksi Donasi & Poin Reward</h3>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th width="5%">No</th>
                <th>Barang Donasi</th>
                <th>Donatur</th>
                <th>Penerima (Pengklaim)</th>
                <th>Tanggal Klaim</th>
                <th>Status</th>
                <th width="22%">Aksi Verifikasi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($daftar_klaim)): ?>
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan klaim donasi.</td>
                </tr>
              <?php else: ?>
                <?php $no = 1; foreach ($daftar_klaim as $row): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><strong><?= htmlspecialchars($row['judul_barang']); ?></strong></td>
                  <td><?= htmlspecialchars($row['nama_donatur']); ?></td>
                  <td><?= htmlspecialchars($row['nama_penerima']); ?></td>
                  <td><?= date('d M Y, H:i', strtotime($row['tanggal_klaim'])); ?></td>
                  <td>
                    <?php if ($row['status_klaim'] == 'menunggu'): ?>
                      <span class="badge text-bg-warning">Menunggu</span>
                    <?php elseif ($row['status_klaim'] == 'disetujui'): ?>
                      <span class="badge text-bg-success">Disetujui (+10 Poin)</span>
                    <?php else: ?>
                      <span class="badge text-bg-danger">Ditolak</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($row['status_klaim'] == 'menunggu'): ?>
                      <a href="index.php?setujui=<?= $row['id_klaim']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Verifikasi serah terima selesai dan berikan +10 Poin ke donatur?')">
                        <i class="bi bi-check-circle"></i> Setujui (+10 Poin)
                      </a>
                      <a href="index.php?tolak=<?= $row['id_klaim']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak klaim ini?')">
                        <i class="bi bi-x-circle"></i> Tolak
                      </a>
                    <?php else: ?>
                      <span class="text-muted small">Sudah diverifikasi</span>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include '../layout/footer.php'; ?>
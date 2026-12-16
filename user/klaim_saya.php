<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../");
    exit;
}
require_once '../config.php';

$id_user = $_SESSION['id_user'];

$riwayat = $db->sql("SELECT k.*, b.judul_barang, b.kategori, b.foto, u.nama AS nama_donatur, u.no_wa 
                     FROM klaim_donasi k 
                     JOIN barang_donasi b ON k.id_barang = b.id_barang 
                     JOIN users u ON b.id_donatur = u.id_user 
                     WHERE k.id_penerima = '$id_user' 
                     ORDER BY k.id_klaim DESC");

include '../layout/header.php';
include '../layout/sidebar.php';
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h3 class="mb-0">Riwayat Klaim Saya</h3>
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
                <th width="12%">Foto</th>
                <th>Barang Diklaim</th>
                <th>Donatur</th>
                <th>Tanggal Klaim</th>
                <th>Status</th>
                <th>Kontak Donatur</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($riwayat)): ?>
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">Kamu belum pernah mengklaim barang donasi.</td>
                </tr>
              <?php else: ?>
                <?php $no = 1; foreach ($riwayat as $row): ?>
                <?php
                  $wa = preg_replace('/^0/', '62', $row['no_wa']);
                  $pesan_wa = urlencode("Halo Kak " . $row['nama_donatur'] . ", saya baru saja mengklaim donasi *" . $row['judul_barang'] . "* di web Donasi Literasi. Kapan kita bisa janjian untuk serah terima?");
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td>
                    <img src="../uploads/<?= htmlspecialchars($row['foto']); ?>" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                  </td>
                  <td>
                    <strong><?= htmlspecialchars($row['judul_barang']); ?></strong><br>
                    <span class="badge text-bg-info"><?= $row['kategori']; ?></span>
                  </td>
                  <td><?= htmlspecialchars($row['nama_donatur']); ?></td>
                  <td><?= date('d M Y, H:i', strtotime($row['tanggal_klaim'])); ?></td>
                  <td>
                    <?php if ($row['status_klaim'] == 'menunggu'): ?>
                      <span class="badge text-bg-warning">Menunggu Verifikasi</span>
                    <?php elseif ($row['status_klaim'] == 'disetujui'): ?>
                      <span class="badge text-bg-success">Selesai / Disetujui</span>
                    <?php else: ?>
                      <span class="badge text-bg-danger">Ditolak</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="https://wa.me/<?= $wa; ?>?text=<?= $pesan_wa; ?>" target="_blank" class="btn btn-sm btn-success">
                      <i class="bi bi-whatsapp"></i> Chat Donatur
                    </a>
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
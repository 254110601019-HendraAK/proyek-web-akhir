<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../");
    exit;
}
require_once '../config.php';

$peringkat = $db->sql("SELECT nama, poin FROM users WHERE role = 'user' ORDER BY poin DESC, nama ASC LIMIT 10");

include '../layout/header.php';
include '../layout/sidebar.php';
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h3 class="mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Papan Peringkat Donatur (Leaderboard)</h3>
      <?php if ($poin_sekarang >= 10): ?>
        <a href="sertifikat.php" target="_blank" class="btn btn-success">
          <i class="bi bi-award-fill me-1"></i> Cetak E-Sertifikat Saya
        </a>
      <?php endif; ?>
    </div>
  </div>
      

      <div class="card">
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th width="10%" class="text-center">Peringkat</th>
                <th>Nama Donatur</th>
                <th>Lencana / Gelar</th>
                <th width="15%" class="text-center">Total Poin</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($peringkat)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted py-4">Belum ada data donatur.</td>
                </tr>
              <?php else: ?>
                <?php $rank = 1; foreach ($peringkat as $row): ?>
                <?php
                  if ($row['poin'] >= 50) {
                      $gelar = '<span class="badge text-bg-danger"><i class="bi bi-gem"></i> Duta Literasi</span>';
                  } elseif ($row['poin'] >= 20) {
                      $gelar = '<span class="badge text-bg-primary"><i class="bi bi-award"></i> Pahlawan Buku</span>';
                  } elseif ($row['poin'] >= 10) {
                      $gelar = '<span class="badge text-bg-success"><i class="bi bi-book"></i> Donatur Aktif</span>';
                  } else {
                      $gelar = '<span class="badge text-bg-secondary">Donatur Pemula</span>';
                  }
                ?>
                <tr>
                  <td class="text-center fw-bold fs-5">
                    <?php if ($rank == 1): ?> 🥇 #1
                    <?php elseif ($rank == 2): ?> 🥈 #2
                    <?php elseif ($rank == 3): ?> 🥉 #3
                    <?php else: ?> #<?= $rank; ?>
                    <?php endif; ?>
                  </td>
                  <td class="fw-bold"><?= htmlspecialchars($row['nama']); ?></td>
                  <td><?= $gelar; ?></td>
                  <td class="text-center">
                    <span class="badge text-bg-warning fs-6">
                      <i class="bi bi-star-fill"></i> <?= $row['poin']; ?> Poin
                    </span>
                  </td>
                </tr>
                <?php $rank++; endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include '../layout/footer.php'; ?>
<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../");
    exit;
}
require_once '../config.php';

$users = $db->sql("SELECT * FROM users ORDER BY role ASC, poin DESC");

include '../layout/header.php';
include '../layout/sidebar.php';
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h3 class="mb-0">Data Pengguna & Akumulasi Poin</h3>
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
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No. WhatsApp</th>
                <th>Role</th>
                <th>Total Poin</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($users as $u): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($u['nama']); ?></strong></td>
                <td><?= htmlspecialchars($u['email']); ?></td>
                <td><?= htmlspecialchars($u['no_wa']); ?></td>
                <td>
                  <span class="badge <?= $u['role'] == 'admin' ? 'text-bg-danger' : 'text-bg-primary'; ?>">
                    <?= strtoupper($u['role']); ?>
                  </span>
                </td>
                <td><span class="badge text-bg-warning"><?= $u['poin']; ?> Poin</span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include '../layout/footer.php'; ?>
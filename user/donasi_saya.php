<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../");
    exit;
}
require_once '../config.php';

$id_user = $_SESSION['id_user'];

// CREATE
if (isset($_POST['tambah'])) {
    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];
    $nama_baru = time() . '_' . $nama_file;
    move_uploaded_file($tmp_file, '../uploads/' . $nama_baru);

    $simpan = $db->insert('barang_donasi', [
        'id_donatur'   => $id_user,
        'judul_barang' => $_POST['judul_barang'],
        'kategori'     => $_POST['kategori'],
        'kondisi'      => $_POST['kondisi'],
        'deskripsi'    => $_POST['deskripsi'],
        'foto'         => $nama_baru,
        'status'       => 'tersedia'
    ]);

    if ($simpan == 1) {
        echo "<script>alert('Barang donasi berhasil ditambahkan!'); window.location='donasi_saya.php';</script>";
        exit;
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id_barang = $_POST['id_barang'];
    $data_update = [
        'judul_barang' => $_POST['judul_barang'],
        'kategori'     => $_POST['kategori'],
        'kondisi'      => $_POST['kondisi'],
        'deskripsi'    => $_POST['deskripsi']
    ];

    if (!empty($_FILES['foto']['name'])) {
        $nama_file = $_FILES['foto']['name'];
        $tmp_file  = $_FILES['foto']['tmp_name'];
        $nama_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_file, '../uploads/' . $nama_baru);
        $data_update['foto'] = $nama_baru;
    }

    $ubah = $db->save('barang_donasi', $data_update, ['id_barang' => $id_barang, 'id_donatur' => $id_user]);

    if ($ubah == 1) {
        echo "<script>alert('Data donasi berhasil diperbarui!'); window.location='donasi_saya.php';</script>";
        exit;
    }
}

// DELETE
if (isset($_GET['hapus'])) {
    $id_barang = $_GET['hapus'];
    $barang = $db->get('barang_donasi', ['id_barang' => $id_barang, 'id_donatur' => $id_user]);
    if ($barang && !empty($barang['foto']) && file_exists('../uploads/' . $barang['foto'])) {
        unlink('../uploads/' . $barang['foto']);
    }
    $db->del('barang_donasi', ['id_barang' => $id_barang, 'id_donatur' => $id_user]);
    echo "<script>alert('Data donasi berhasil dihapus!'); window.location='donasi_saya.php';</script>";
    exit;
}

$data_donasi = $db->getWhere('barang_donasi', ['id_donatur' => $id_user]);

include '../layout/header.php';
include '../layout/sidebar.php';
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Kelola Donasi Saya</h3>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Tambah Donasi Baru
      </button>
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
                <th>Judul Barang</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Status</th>
                <th width="15%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($data_donasi)): ?>
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">Belum ada barang yang kamu donasikan.</td>
                </tr>
              <?php else: ?>
                <?php $no = 1; foreach ($data_donasi as $row): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td>
                    <img src="../uploads/<?= htmlspecialchars($row['foto']); ?>" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                  </td>
                  <td>
                    <strong><?= htmlspecialchars($row['judul_barang']); ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($row['deskripsi']); ?></small>
                  </td>
                  <td><span class="badge text-bg-info"><?= $row['kategori']; ?></span></td>
                  <td><?= htmlspecialchars($row['kondisi']); ?></td>
                  <td>
                    <?php if ($row['status'] == 'tersedia'): ?>
                      <span class="badge text-bg-success">Tersedia</span>
                    <?php elseif ($row['status'] == 'dipesan'): ?>
                      <span class="badge text-bg-warning">Dipesan</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Selesai</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_barang']; ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <a href="donasi_saya.php?hapus=<?= $row['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus barang donasi ini?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['id_barang']; ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <form action="" method="post" enctype="multipart/form-data">
                        <div class="modal-header">
                          <h5 class="modal-title">Edit Barang Donasi</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">
                          <div class="mb-3">
                            <label class="form-label">Judul Buku / Nama Alat Tulis</label>
                            <input type="text" name="judul_barang" class="form-control" value="<?= htmlspecialchars($row['judul_barang']); ?>" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                              <option value="Buku Pelajaran" <?= $row['kategori'] == 'Buku Pelajaran' ? 'selected' : ''; ?>>Buku Pelajaran</option>
                              <option value="Novel/Bacaan" <?= $row['kategori'] == 'Novel/Bacaan' ? 'selected' : ''; ?>>Novel/Bacaan</option>
                              <option value="Alat Tulis" <?= $row['kategori'] == 'Alat Tulis' ? 'selected' : ''; ?>>Alat Tulis</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Kondisi Barang</label>
                            <input type="text" name="kondisi" class="form-control" value="<?= htmlspecialchars($row['kondisi']); ?>" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Ganti Foto (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" name="update" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Donasi Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Judul Buku / Nama Alat Tulis</label>
            <input type="text" name="judul_barang" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
              <option value="Buku Pelajaran">Buku Pelajaran</option>
              <option value="Novel/Bacaan">Novel/Bacaan</option>
              <option value="Alat Tulis">Alat Tulis</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Kondisi Barang</label>
            <input type="text" name="kondisi" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi Singkat</label>
            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Foto Barang</label>
            <input type="file" name="foto" class="form-control" accept="image/*" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="tambah" class="btn btn-primary">Simpan Donasi</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../layout/footer.php'; ?>
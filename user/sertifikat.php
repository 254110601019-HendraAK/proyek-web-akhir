<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../");
    exit;
}
require_once '../config.php';

// Ambil data terbaru user dari database
$user = $db->get('users', ['id_user' => $_SESSION['id_user']]);

// minimal harus punya 10 poin untuk mencetak sertifikat
if (!$user || $user['poin'] < 10) {
    echo "<script>alert('Kumpulkan minimal 10 Poin Reward (1 donasi terverifikasi) untuk membuka E-Sertifikat!'); window.location='leaderboard.php';</script>";
    exit;
}

// Tentukan gelar berdasarkan poin
if ($user['poin'] >= 50) {
    $gelar = "DUTA LITERASI";
} elseif ($user['poin'] >= 20) {
    $gelar = "PAHLAWAN BUKU";
} else {
    $gelar = "DONATUR AKTIF";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-Sertifikat Apresiasi - <?= htmlspecialchars($user['nama']); ?></title>
  <link rel="stylesheet" href="../assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      background-color: #e9ecef;
      font-family: 'Georgia', serif;
    }
    .sertifikat-box {
      max-width: 900px;
      margin: 30px auto;
      background: #fffdf7;
      padding: 50px;
      border: 12px double #1a3c6e;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      position: relative;
      text-align: center;
    }
    .sertifikat-inner {
      border: 2px solid #c59b27;
      padding: 40px 30px;
    }
    .judul-sertifikat {
      font-size: 38px;
      font-weight: bold;
      color: #1a3c6e;
      letter-spacing: 3px;
      margin-bottom: 5px;
    }
    .sub-judul {
      font-size: 16px;
      color: #c59b27;
      font-weight: bold;
      letter-spacing: 2px;
      margin-bottom: 30px;
    }
    .nama-penerima {
      font-size: 36px;
      font-weight: bold;
      color: #212529;
      border-bottom: 2px solid #1a3c6e;
      display: inline-block;
      padding: 0 40px 5px;
      margin: 15px 0;
    }
    .badge-gelar {
      background-color: #1a3c6e;
      color: #fff;
      padding: 8px 24px;
      font-size: 16px;
      letter-spacing: 2px;
      display: inline-block;
      margin: 15px 0;
      font-family: sans-serif;
    }
    @media print {
      .no-print { display: none !important; }
      body { background: #fff; }
      .sertifikat-box { margin: 0; box-shadow: none; width: 100%; max-width: 100%; }
    }
  </style>
</head>
<body>

<div class="container text-center mt-3 no-print">
  <button onclick="window.print()" class="btn btn-primary me-2">
    <i class="bi bi-printer-fill"></i> Cetak / Simpan PDF
  </button>
  <a href="leaderboard.php" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali ke Papan Peringkat
  </a>
</div>

<div class="sertifikat-box">
  <div class="sertifikat-inner">
    <div class="mb-2">
      <i class="bi bi-award-fill text-warning" style="font-size: 55px;"></i>
    </div>
    <div class="judul-sertifikat">SERTIFIKAT APRESIASI</div>
    <div class="sub-judul">PENGHARGAAN KONTRIBUSI LITERASI & DONASI BUKU</div>

    <p class="fs-5 text-muted mt-4 mb-1">Diberikan dengan bangga kepada:</p>
    <div class="nama-penerima"><?= htmlspecialchars($user['nama']); ?></div>

    <p class="fs-5 mt-3 px-4" style="line-height: 1.7;">
      Atas partisipasi aktif dan kepeduliannya dalam berbagi buku bacaan serta alat tulis melalui platform <b>Donasi Literasi</b>, sehingga berhak menyandang predikat:
    </p>

    <div class="badge-gelar">★ <?= $gelar; ?> (<?= $user['poin']; ?> POIN) ★</div>

    <div class="row mt-5 pt-3">
      <div class="col-6 text-start ps-4">
        <small class="text-muted d-block">ID Donatur: #DL-<?= str_pad($user['id_user'], 4, '0', STR_PAD_LEFT); ?></small>
        <small class="text-muted">Diterbitkan pada: <?= date('d F Y'); ?></small>
      </div>
      <div class="col-6 text-end pe-4">
        <p class="mb-5 fw-bold">Administrator Donasi Literasi</p>
        <p class="mb-0 text-decoration-underline fw-bold">Tim Pengelola Platform</p>
      </div>
    </div>
  </div>
</div>

</body>
</html>
<?php
require_once "config/database.php";
$pageTitle = "Pendaftaran Berhasil";
$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT b.*, p.name AS psychologist_name FROM bookings b JOIN psychologists p ON b.psychologist_id=p.id WHERE b.id=?");
$stmt->execute([$id]);
$booking = $stmt->fetch();
require "includes/header.php";
?>
<main class="section container">
  <div class="success-card">
    <div class="success-icon">✓</div><span class="eyebrow">Pendaftaran tersimpan</span>
    <h1 class="page-title">Terima kasih sudah mendaftar.</h1>
    <?php if ($booking): ?>
      <p>Permintaan konsultasimu berhasil disimpan ke database lokal.</p>
      <div class="summary">
        <div><span>Nomor pendaftaran</span><strong>#<?= (int)$booking["id"] ?></strong></div>
        <div><span>Nama</span><strong><?= htmlspecialchars($booking["name"]) ?></strong></div>
        <div><span>Psikolog pilihan</span><strong><?= htmlspecialchars($booking["psychologist_name"]) ?></strong></div>
        <div><span>Jadwal</span><strong><?= date("d-m-Y", strtotime($booking["consult_date"])) ?> · <?= htmlspecialchars(substr($booking["consult_time"],0,5)) ?> WIB</strong></div>
        <div><span>Status</span><strong><span class="status status-menunggu">Menunggu</span></strong></div>
      </div>
      <p class="form-help">Ini adalah konfirmasi dari prototipe lokal, bukan konfirmasi janji temu sungguhan.</p>
    <?php else: ?><p>Data pendaftaran tidak ditemukan. Silakan periksa kembali atau buat pendaftaran baru.</p><?php endif; ?>
    <a class="btn" href="index.php">Kembali ke Beranda</a>
  </div>
</main>
<?php require "includes/footer.php"; ?>

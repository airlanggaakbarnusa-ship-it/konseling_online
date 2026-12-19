<?php
require_once "config/database.php";
$pageTitle = "Daftar Psikolog";
$doctors = $pdo->query("SELECT * FROM psychologists WHERE active=1 ORDER BY id")->fetchAll();
require "includes/header.php";
?>
<main class="section container">
  <div class="section-heading"><span class="eyebrow">Pendamping pilihan</span><h1 class="page-title">Pilih psikolog yang sesuai</h1><p>Kenali bidang layanan dari setiap profil sebelum mengajukan jadwal konsultasi.</p></div>
  <div class="doctor-grid">
    <?php foreach ($doctors as $doctor): ?>
      <article class="doctor-card">
        <div class="doctor-avatar"><?= htmlspecialchars($doctor["avatar"]) ?></div>
        <h3><?= htmlspecialchars($doctor["name"]) ?></h3>
        <span class="doctor-role"><?= htmlspecialchars($doctor["specialty"]) ?></span>
        <p><?= htmlspecialchars($doctor["description"]) ?></p>
        <div class="doctor-bottom"><span class="chip"><?= htmlspecialchars($doctor["focus"]) ?></span><a class="btn btn-small" href="booking.php?psychologist=<?= (int)$doctor["id"] ?>">Pilih</a></div>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="notice">Catatan: nama, profil, dan jadwal psikolog pada website ini merupakan data contoh untuk demonstrasi tugas kuliah, bukan daftar tenaga profesional terverifikasi.</p>
</main>
<?php require "includes/footer.php"; ?>

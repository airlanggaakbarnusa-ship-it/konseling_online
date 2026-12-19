<?php
require_once "config/database.php";
$pageTitle = "Beranda";
$totalDoctors = (int)$pdo->query("SELECT COUNT(*) FROM psychologists WHERE active=1")->fetchColumn();
require "includes/header.php";
?>
<main>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow"><i></i> Ruang aman untuk dirimu</span>
      <h1>Tak harus menghadapi semuanya <em>sendirian.</em></h1>
      <p>Temukan ruang untuk bercerita, memahami perasaan, dan melangkah dengan lebih tenang melalui layanan konseling online.</p>
      <div class="hero-actions"><a class="btn" href="booking.php">Mulai Konsultasi <span>→</span></a><a class="btn btn-outline" href="psikolog.php">Lihat Psikolog</a></div>
      <div class="hero-proof"><span>✓</span> Pendaftaran mudah · Pilih jadwal sendiri</div>
    </div>
    <div class="hero-visual">
      <div class="hero-blob"><div class="hero-card"><div class="plant">🌿</div><strong>Mulai dari ceritamu</strong><small>Pelan-pelan, satu langkah setiap waktu.</small></div></div>
      <div class="float-note note-top">✨ Kamu berharga</div><div class="float-note note-bottom">💬 Didengarkan tanpa dihakimi</div>
    </div>
  </div>
</section>

<section class="section container">
  <div class="section-heading"><span class="eyebrow">Kenapa RuangRasa?</span><h2>Ruang kecil untuk merawat diri</h2><p>Kesehatan emosional juga penting. Mulailah dengan langkah sederhana yang terasa nyaman bagimu.</p></div>
  <div class="feature-grid">
    <article class="feature"><div class="feature-icon">🔒</div><h3>Privasi diperhatikan</h3><p>Data pendaftaran digunakan untuk keperluan pengelolaan konsultasi dalam prototipe ini.</p></article>
    <article class="feature"><div class="feature-icon">🗓️</div><h3>Jadwal fleksibel</h3><p>Pilih tanggal dan waktu konsultasi melalui formulir pendaftaran yang tersedia.</p></article>
    <article class="feature"><div class="feature-icon">🤝</div><h3>Pendampingan suportif</h3><p>Temukan pilihan psikolog berdasarkan topik konsultasi yang ingin dibahas.</p></article>
  </div>
</section>

<section class="section soft-section">
  <div class="container">
    <div class="section-heading"><span class="eyebrow">Pendamping pilihan</span><h2>Kenali psikolog kami</h2><p>Ada <?= $totalDoctors ?> profil psikolog contoh yang tersedia pada sistem.</p></div>
    <div class="center"><a class="btn" href="psikolog.php">Lihat Semua Psikolog <span>→</span></a></div>
  </div>
</section>

<section class="section container cta-section">
  <div><span class="eyebrow">Satu langkah kecil</span><h2>Siap memulai percakapan?</h2><p>Buat permintaan jadwal konsultasi melalui formulir yang tersedia.</p></div>
  <a class="btn btn-white" href="booking.php">Daftar Konsultasi →</a>
</section>
</main>
<?php require "includes/footer.php"; ?>

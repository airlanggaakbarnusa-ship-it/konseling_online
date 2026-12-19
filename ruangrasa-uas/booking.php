<?php
require_once "config/database.php";
$pageTitle = "Pendaftaran Konsultasi";
$doctors = $pdo->query("SELECT id,name,specialty FROM psychologists WHERE active=1 ORDER BY name")->fetchAll();
$errors = [];
$success = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $psychologistId = (int)($_POST["psychologist_id"] ?? 0);
    $consultDate = $_POST["consult_date"] ?? "";
    $consultTime = $_POST["consult_time"] ?? "";
    $topic = trim($_POST["topic"] ?? "");
    if ($name === "" || mb_strlen($name) < 2) $errors[] = "Nama wajib diisi (minimal 2 karakter).";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Masukkan alamat email yang valid.";
    if ($phone === "") $errors[] = "Nomor HP wajib diisi.";
    if ($psychologistId < 1) $errors[] = "Silakan pilih psikolog.";
    if ($consultDate === "" || $consultDate < date("Y-m-d")) $errors[] = "Pilih tanggal hari ini atau setelahnya.";
    if ($consultTime === "") $errors[] = "Silakan pilih waktu konsultasi.";
    if ($topic === "") $errors[] = "Silakan pilih topik konsultasi.";
    if (!$errors) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM psychologists WHERE id=? AND active=1");
        $check->execute([$psychologistId]);
        if (!(int)$check->fetchColumn()) {
            $errors[] = "Psikolog yang dipilih tidak tersedia.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO bookings (name,email,phone,psychologist_id,consult_date,consult_time,topic,status) VALUES (?,?,?,?,?,?,?,'Menunggu')");
            $stmt->execute([$name,$email,$phone,$psychologistId,$consultDate,$consultTime,$topic]);
            header("Location: booking-success.php?id=" . $pdo->lastInsertId());
            exit;
        }
    }
}
$selected = (int)($_GET["psychologist"] ?? 0);
require "includes/header.php";
?>
<main class="section container">
  <div class="booking-layout">
    <div class="booking-intro"><span class="eyebrow">Buat janji konsultasi</span><h1 class="page-title">Mulai ceritakan kebutuhanmu.</h1><p>Isi formulir berikut untuk mengajukan jadwal konsultasi. Admin dapat melihat dan mengelola permintaan melalui halaman dashboard.</p><div class="notice"><strong>Informasi prototipe</strong><br>Website ini dibuat untuk demonstrasi tugas kuliah. Data pendaftaran disimpan di database lokal Laragon dan tidak dikirim ke psikolog sungguhan. Hindari memasukkan cerita pribadi atau informasi sensitif.</div></div>
    <form class="form-card" method="post" action="booking.php">
      <h2>Formulir Pendaftaran</h2>
      <?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><div>• <?= htmlspecialchars($error) ?></div><?php endforeach; ?></div><?php endif; ?>
      <div class="form-grid">
        <div class="form-field"><label for="name">Nama lengkap</label><input id="name" name="name" value="<?= htmlspecialchars($_POST["name"] ?? "") ?>" placeholder="Masukkan nama" required></div>
        <div class="form-field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" placeholder="nama@email.com" required></div>
        <div class="form-field"><label for="phone">Nomor HP</label><input id="phone" name="phone" value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>" placeholder="08xxxxxxxxxx" required></div>
        <div class="form-field"><label for="psychologist_id">Pilih psikolog</label><select id="psychologist_id" name="psychologist_id" required><option value="">-- Pilih psikolog --</option><?php foreach ($doctors as $d): ?><option value="<?= (int)$d["id"] ?>" <?= $selected===(int)$d["id"] || (int)($_POST["psychologist_id"] ?? 0)===(int)$d["id"] ? "selected" : "" ?>><?= htmlspecialchars($d["name"] . " — " . $d["specialty"]) ?></option><?php endforeach; ?></select></div>
        <div class="form-field"><label for="consult_date">Tanggal konsultasi</label><input id="consult_date" type="date" name="consult_date" min="<?= date("Y-m-d") ?>" value="<?= htmlspecialchars($_POST["consult_date"] ?? "") ?>" required></div>
        <div class="form-field"><label for="consult_time">Waktu konsultasi</label><select id="consult_time" name="consult_time" required><option value="">-- Pilih waktu --</option><?php foreach (["09:00","10:00","11:00","13:00","14:00","15:00"] as $t): ?><option value="<?= $t ?>" <?= ($_POST["consult_time"] ?? "")===$t ? "selected" : "" ?>><?= $t ?> WIB</option><?php endforeach; ?></select></div>
        <div class="form-field full"><label for="topic">Topik konsultasi</label><select id="topic" name="topic" required><option value="">-- Pilih topik --</option><?php foreach (["Stres dan tekanan aktivitas","Pengembangan diri","Pendidikan atau perkuliahan","Keluarga dan hubungan sosial","Lainnya"] as $t): ?><option <?= ($_POST["topic"] ?? "")===$t ? "selected" : "" ?>><?= htmlspecialchars($t) ?></option><?php endforeach; ?></select></div>
      </div>
      <p class="form-help">Pastikan data yang dimasukkan sudah benar sebelum mengirim formulir.</p>
      <button class="btn btn-block" type="submit">Kirim Pendaftaran →</button>
    </form>
  </div>
</main>
<?php require "includes/footer.php"; ?>

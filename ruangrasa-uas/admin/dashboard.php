<?php
session_start();
if (empty($_SESSION["admin_logged_in"])) { header("Location: login.php"); exit; }
require_once "../config/database.php";
$filter = $_GET["status"] ?? "";
$params = [];
$sql = "SELECT b.*, p.name AS psychologist_name FROM bookings b JOIN psychologists p ON b.psychologist_id=p.id";
if (in_array($filter, ["Menunggu","Diterima","Selesai","Ditolak"], true)) { $sql .= " WHERE b.status=?"; $params[] = $filter; }
$sql .= " ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $bookings = $stmt->fetchAll();
$total = (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$waiting = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Menunggu'")->fetchColumn();
$accepted = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Diterima'")->fetchColumn();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard Admin | RuangRasa</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<header class="admin-header"><div class="container admin-head-inner"><a class="brand brand-light" href="../index.php"><span class="brand-icon">♡</span> RuangRasa <small>Admin</small></a><div>Halo, <?= htmlspecialchars($_SESSION["admin_name"] ?? "Admin") ?> · <a href="logout.php">Keluar</a></div></div></header>
<main class="container admin-main"><div class="admin-title"><div><span class="eyebrow">Panel pengelola</span><h1>Dashboard Pendaftaran</h1><p>Kelola permintaan jadwal konsultasi yang masuk.</p></div><a class="btn btn-outline" href="../index.php">Lihat Website ↗</a></div>
<div class="stats-grid"><div class="stat-card"><span>Total pendaftaran</span><strong><?= $total ?></strong></div><div class="stat-card"><span>Menunggu</span><strong><?= $waiting ?></strong></div><div class="stat-card"><span>Diterima</span><strong><?= $accepted ?></strong></div></div>
<div class="table-card"><div class="table-top"><h2>Data Konsultasi</h2><form method="get"><select name="status" onchange="this.form.submit()"><option value="">Semua status</option><?php foreach(["Menunggu","Diterima","Selesai","Ditolak"] as $s): ?><option <?= $filter===$s?"selected":"" ?>><?= $s ?></option><?php endforeach; ?></select></form></div>
<div class="table-scroll"><table><thead><tr><th>No.</th><th>Pendaftar</th><th>Psikolog</th><th>Jadwal</th><th>Topik</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$bookings): ?><tr><td colspan="7" class="empty">Belum ada data pendaftaran.</td></tr><?php else: foreach($bookings as $i=>$b): ?>
<tr><td><?= $i+1 ?></td><td><b><?= htmlspecialchars($b["name"]) ?></b><small><?= htmlspecialchars($b["email"]) ?><br><?= htmlspecialchars($b["phone"]) ?></small></td><td><?= htmlspecialchars($b["psychologist_name"]) ?></td><td><?= date("d-m-Y",strtotime($b["consult_date"])) ?><small><?= htmlspecialchars(substr($b["consult_time"],0,5)) ?> WIB</small></td><td><?= htmlspecialchars($b["topic"]) ?></td><td><span class="status status-<?= strtolower($b["status"]) ?>"><?= htmlspecialchars($b["status"]) ?></span></td><td><form class="status-form" method="post" action="update-status.php"><input type="hidden" name="id" value="<?= (int)$b["id"] ?>"><select name="status"><option <?= $b["status"]==="Menunggu"?"selected":"" ?>>Menunggu</option><option <?= $b["status"]==="Diterima"?"selected":"" ?>>Diterima</option><option <?= $b["status"]==="Selesai"?"selected":"" ?>>Selesai</option><option <?= $b["status"]==="Ditolak"?"selected":"" ?>>Ditolak</option></select><button class="btn btn-small" type="submit">Simpan</button></form></td></tr>
<?php endforeach; endif; ?>
</tbody></table></div></div><p class="admin-footnote">Data ini tersimpan pada database MySQL lokal. Gunakan hanya data contoh untuk demonstrasi tugas.</p></main></body></html>

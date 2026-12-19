<?php
session_start();
if (empty($_SESSION["admin_logged_in"])) { header("Location: login.php"); exit; }
require_once "../config/database.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $status = $_POST["status"] ?? "";
    $allowed = ["Menunggu","Diterima","Selesai","Ditolak"];
    if ($id > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE bookings SET status=? WHERE id=?");
        $stmt->execute([$status,$id]);
    }
}
header("Location: dashboard.php");
exit;

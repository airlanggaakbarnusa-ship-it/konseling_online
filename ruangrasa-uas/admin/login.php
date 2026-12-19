<?php
session_start();
if (!empty($_SESSION["admin_logged_in"])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["username"] ?? "");
    $pass = $_POST["password"] ?? "";
    // Akun demo untuk tugas. Ganti sebelum website dipublikasikan.
    if ($user === "admin" && $pass === "admin123") {
        session_regenerate_id(true);
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_name"] = "Administrator";
        header("Location: dashboard.php"); exit;
    } else $error = "Username atau password tidak sesuai.";
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login Admin | RuangRasa</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="login-body"><main class="login-card"><a class="brand" href="../index.php"><span class="brand-icon">♡</span> RuangRasa</a><span class="eyebrow">Panel pengelola</span><h1>Login Admin</h1><p>Masuk untuk mengelola pendaftaran konsultasi.</p>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post"><div class="form-field"><label>Username</label><input name="username" required autocomplete="username"></div><div class="form-field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="btn btn-block" type="submit">Masuk</button></form>
<div class="login-hint">Akun demo: <b>admin</b> · Password: <b>admin123</b></div><a class="back-link" href="../index.php">← Kembali ke website</a></main></body></html>

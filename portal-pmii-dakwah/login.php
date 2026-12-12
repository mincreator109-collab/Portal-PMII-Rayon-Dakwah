<?php
session_start();
require_once 'config/koneksi.php';
require_once 'config/logo.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit;
}

$logoUrl = getRayonLogoPath('');
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, nama_lengkap, username, password FROM admins WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama_lengkap'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: admin/dashboard.php");
        exit;
    } else {
        $error = "Username atau password admin salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — PMII Rayon Dakwah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="ambient-field" aria-hidden="true">
    <div class="liquid-blob blob-forest"></div>
    <div class="liquid-blob blob-gold"></div>
    <div class="liquid-blob blob-cobalt"></div>
</div>

<header class="navbar">
    <div class="navbar-inner">
        <a href="index.php" class="brand">
            <div class="brand-logo-wrap">
                <?php if ($logoUrl): ?>
                    <img src="<?= htmlspecialchars($logoUrl); ?>" alt="Logo PMII Rayon Dakwah">
                <?php else: ?>
                    <span class="brand-logo-fallback">PMII<br>DAKWAH</span>
                <?php endif; ?>
            </div>
            <div class="brand-text">
                <h1>Rayon Dakwah</h1>
                <span>Komisariat UINSI Samarinda</span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="kader.php">Anggota &amp; Senior</a></li>
            <li><a href="berita.php">Warta Rayon</a></li>
        </ul>
    </div>
</header>

<div class="auth-box">
    <h3 style="color: var(--forest-deep); font-size: 1.5rem; margin-bottom: 4px;">Login Pengurus Admin</h3>
    <p style="color: var(--ink-soft); font-size: 0.9rem; margin-bottom: 20px;">Masuk untuk mengelola data kader dan publikasi berita</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>
        <div class="alert alert-success">Kata sandi admin berhasil diperbarui. Silakan login kembali.</div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username Admin</label>
            <input type="text" name="username" required placeholder="Masukkan username">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Masukkan password">
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk ke Panel Admin</button>
    </form>

    <div style="text-align: center; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--line-soft); font-size: 0.88rem;">
        Lupa kata sandi? <a href="reset_password.php" style="color: var(--cobalt-ink); font-weight: 600;">Reset kata sandi admin</a>
    </div>
</div>

</body>
</html>

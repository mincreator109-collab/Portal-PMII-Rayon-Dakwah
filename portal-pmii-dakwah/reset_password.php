<?php
session_start();
require_once 'config/koneksi.php';
require_once 'config/logo.php';

$logoUrl = getRayonLogoPath('');
$error = "";
$infoMsg = "";
$resetLinkLocal = "";

$tokenParam = $_GET['token'] ?? ($_POST['token'] ?? '');
$adminByToken = null;

if (!empty($tokenParam)) {
    $stmt = mysqli_prepare($conn, "SELECT id, username, email, reset_expires FROM admins WHERE reset_token = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $tokenParam);
    mysqli_stmt_execute($stmt);
    $adminByToken = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$adminByToken || strtotime($adminByToken['reset_expires']) < time()) {
        $error = "Token reset kata sandi tidak valid atau sudah kedaluwarsa.";
        $adminByToken = null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'request';

    if ($action === 'request') {
        $usernameInput = trim($_POST['username']);
        $stmt = mysqli_prepare($conn, "SELECT id, username, email FROM admins WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $usernameInput);
        mysqli_stmt_execute($stmt);
        $adminData = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$adminData) {
            $error = "Username admin tidak ditemukan.";
        } else {
            $token = bin2hex(random_bytes(24));
            $expires = date('Y-m-d H:i:s', time() + 3600);
            $targetEmail = !empty($adminData['email']) ? $adminData['email'] : ADMIN_RESET_EMAIL;

            $upd = mysqli_prepare($conn, "UPDATE admins SET reset_token = ?, reset_expires = ? WHERE id = ?");
            mysqli_stmt_bind_param($upd, "ssi", $token, $expires, $adminData['id']);
            mysqli_stmt_execute($upd);

            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $baseDir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            $resetLinkLocal = $scheme . "://" . $host . $baseDir . "/reset_password.php?token=" . $token;

            $subject = "Reset Kata Sandi Admin - PMII Rayon Dakwah UINSI";
            $message = "Halo Admin Rayon Dakwah,\n\nPermintaan reset kata sandi untuk akun '{$adminData['username']}' telah dibuat.\nKlik tautan berikut untuk mengatur kata sandi baru (berlaku 1 jam):\n" . $resetLinkLocal;
            $headers = "From: noreply@pmii-dakwah.local\r\nContent-Type: text/plain; charset=UTF-8";

            $mailSent = @mail($targetEmail, $subject, $message, $headers);

            if ($mailSent) {
                $infoMsg = "Permintaan reset kata sandi telah dikirim ke email " . htmlspecialchars($targetEmail) . ".";
            } else {
                $infoMsg = "Token reset telah dibuat untuk email " . htmlspecialchars($targetEmail) . ". Jika server lokal belum memakai SMTP, buka tautan di bawah ini:";
            }
        }
    } elseif ($action === 'save_new_password' && $adminByToken) {
        $passBaru = $_POST['password_baru'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';

        if (strlen($passBaru) < 6) {
            $error = "Kata sandi baru minimal 6 karakter.";
        } elseif ($passBaru !== $konfirmasi) {
            $error = "Konfirmasi kata sandi baru tidak sama.";
        } else {
            $hashBaru = password_hash($passBaru, PASSWORD_DEFAULT);
            $upd = mysqli_prepare($conn, "UPDATE admins SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
            mysqli_stmt_bind_param($upd, "si", $hashBaru, $adminByToken['id']);
            mysqli_stmt_execute($upd);

            header("Location: login.php?reset=success");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi — PMII Rayon Dakwah</title>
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
            <li><a href="login.php" class="btn-nav-login">Login Admin</a></li>
        </ul>
    </div>
</header>

<div class="auth-box">
    <h3 style="color: var(--forest-deep); font-size: 1.45rem; margin-bottom: 4px;">Reset Kata Sandi Admin</h3>
    <p style="color: var(--ink-soft); font-size: 0.88rem; margin-bottom: 18px;">
        Email terdaftar: <strong><?= htmlspecialchars(ADMIN_RESET_EMAIL); ?></strong>
    </p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($infoMsg): ?>
        <div class="alert alert-info"><?= $infoMsg; ?></div>
    <?php endif; ?>

    <?php if (!empty($resetLinkLocal)): ?>
        <div class="alert alert-success" style="word-break: break-all;">
            Tautan Reset:<br>
            <a href="<?= htmlspecialchars($resetLinkLocal); ?>" style="color: var(--forest-deep); text-decoration: underline;">
                <?= htmlspecialchars($resetLinkLocal); ?>
            </a>
        </div>
    <?php endif; ?>

    <?php if ($adminByToken): ?>
        <form method="POST">
            <input type="hidden" name="action" value="save_new_password">
            <input type="hidden" name="token" value="<?= htmlspecialchars($tokenParam); ?>">
            <div class="form-group">
                <label>Kata Sandi Baru</label>
                <input type="password" name="password_baru" required placeholder="Minimal 6 karakter">
            </div>
            <div class="form-group">
                <label>Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="konfirmasi_password" required placeholder="Ulangi kata sandi baru">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Kata Sandi Baru</button>
        </form>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="action" value="request">
            <div class="form-group">
                <label>Username Admin</label>
                <input type="text" name="username" required value="dakwah_admin">
            </div>
            <div class="form-group">
                <label>Email Penerima Reset</label>
                <input type="email" value="<?= htmlspecialchars(ADMIN_RESET_EMAIL); ?>" readonly>
            </div>
            <button type="submit" class="btn btn-cobalt" style="width: 100%;">Buat Tautan Reset</button>
        </form>
    <?php endif; ?>

    <p style="text-align: center; margin-top: 16px; font-size: 0.88rem;">
        <a href="login.php" style="color: var(--cobalt-ink); font-weight: 600;">&larr; Kembali ke Login</a>
    </p>
</div>

</body>
</html>

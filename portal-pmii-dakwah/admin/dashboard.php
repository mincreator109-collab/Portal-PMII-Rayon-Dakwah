<?php
require_once 'auth_check.php';
require_once '../config/koneksi.php';
require_once '../config/logo.php';

$logoUrl = getRayonLogoPath('../');
$jmlAnggota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM kader WHERE status != 'Senior/Alumni'"))['c'];
$jmlSenior  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM kader WHERE status = 'Senior/Alumni'"))['c'];
$jmlBerita  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM berita"))['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin — PMII Rayon Dakwah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="ambient-field" aria-hidden="true">
    <div class="liquid-blob blob-forest"></div>
    <div class="liquid-blob blob-gold"></div>
    <div class="liquid-blob blob-cobalt"></div>
</div>

<header class="navbar">
    <div class="navbar-inner">
        <a href="../index.php" class="brand">
            <div class="brand-logo-wrap">
                <?php if ($logoUrl): ?>
                    <img src="<?= htmlspecialchars($logoUrl); ?>" alt="Logo Rayon">
                <?php else: ?>
                    <span class="brand-logo-fallback">ADM</span>
                <?php endif; ?>
            </div>
            <div class="brand-text">
                <h1>Panel Pengurus Rayon</h1>
                <span>Login sebagai <?= htmlspecialchars($_SESSION['admin_nama']); ?></span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">Ringkasan</a></li>
            <li><a href="kelola_kader.php">Data Kader &amp; Senior</a></li>
            <li><a href="kelola_berita.php">Kelola Berita</a></li>
            <li><a href="../index.php">Lihat Situs</a></li>
            <li><a href="../logout.php" class="btn-nav-login">Keluar</a></li>
        </ul>
    </div>
</header>

<main class="container">
    <div class="section-header">
        <div>
            <h3>Ringkasan Administrasi Rayon</h3>
            <p>Pengelolaan database anggota, pengurus, senior, dan publikasi rayon</p>
        </div>
    </div>

    <div class="grid-3">
        <div class="glass-form" style="margin-bottom: 0;">
            <span class="cat-pill">Keanggotaan</span>
            <h4 style="font-size: 1.2rem; color: var(--forest-deep); margin-top: 10px;">Anggota &amp; Pengurus Aktif</h4>
            <p class="display-font" style="font-size: 2.3rem; font-weight: 700; color: var(--forest); margin: 8px 0 16px;"><?= $jmlAnggota; ?></p>
            <a href="kelola_kader.php" class="btn btn-primary">Kelola Data Kader</a>
        </div>
        <div class="glass-form" style="margin-bottom: 0;">
            <span class="cat-pill" style="background: rgba(245, 190, 24, 0.22); color: #7A5400; border-color: rgba(201, 150, 6, 0.4);">Alumni</span>
            <h4 style="font-size: 1.2rem; color: var(--forest-deep); margin-top: 10px;">Senior &amp; Alumni Rayon</h4>
            <p class="display-font" style="font-size: 2.3rem; font-weight: 700; color: var(--cobalt-ink); margin: 8px 0 16px;"><?= $jmlSenior; ?></p>
            <a href="kelola_kader.php" class="btn btn-glass">Kelola Data Senior</a>
        </div>
        <div class="glass-form" style="margin-bottom: 0;">
            <span class="cat-pill">Publikasi</span>
            <h4 style="font-size: 1.2rem; color: var(--forest-deep); margin-top: 10px;">Warta &amp; Artikel Rayon</h4>
            <p class="display-font" style="font-size: 2.3rem; font-weight: 700; color: var(--forest); margin: 8px 0 16px;"><?= $jmlBerita; ?></p>
            <a href="kelola_berita.php" class="btn btn-gold">Tulis / Kelola Berita</a>
        </div>
    </div>
</main>

<footer>
    <div class="footer-inner">
        <span>&copy; 2026 <strong>Panel Administrasi PMII Rayon Dakwah</strong> &mdash; UINSI Samarinda.</span>
    </div>
</footer>
</body>
</html>

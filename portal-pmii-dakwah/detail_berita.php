<?php
session_start();
require_once 'config/koneksi.php';
require_once 'config/logo.php';

$logoUrl = getRayonLogoPath('');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM berita WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$berita = mysqli_fetch_assoc($result);

if (!$berita) {
    header("Location: berita.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($berita['judul']); ?> — PMII Rayon Dakwah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="ambient-field" aria-hidden="true">
    <div class="liquid-blob blob-forest"></div>
    <div class="liquid-blob blob-gold"></div>
    <div class="liquid-blob blob-cobalt"></div>
</div>
<div class="top-bar">
    <div class="top-bar-inner">
        <span>Rayon Dakwah &bull; Komisariat UINSI Samarinda</span>
        <span class="tagline">Dzikir, Fikir, dan Amal Shaleh</span>
    </div>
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
            <li><a href="berita.php" class="active">Warta Rayon</a></li>
        </ul>
    </div>
</header>

<main class="container" style="max-width: 820px;">
    <article class="glass-form" style="padding: 34px;">
        <div class="meta-line">
            <span class="cat-pill"><?= htmlspecialchars($berita['kategori']); ?></span>
            <span>&bull;</span>
            <span><?= date('d F Y', strtotime($berita['tanggal'])); ?></span>
            <span>&bull;</span>
            <span>Oleh <strong><?= htmlspecialchars($berita['penulis']); ?></strong></span>
        </div>

        <h2 style="color: var(--forest-deep); font-size: 1.95rem; margin: 10px 0 20px; line-height: 1.24;">
            <?= htmlspecialchars($berita['judul']); ?>
        </h2>

        <?php if (!empty($berita['gambar']) && file_exists('uploads/berita/' . $berita['gambar'])): ?>
            <img src="uploads/berita/<?= htmlspecialchars($berita['gambar']); ?>" alt="<?= htmlspecialchars($berita['judul']); ?>" class="news-hero-img">
        <?php endif; ?>

        <div style="font-size: 1.03rem; line-height: 1.82; color: var(--ink);">
            <?= nl2br(htmlspecialchars($berita['isi'])); ?>
        </div>

        <div style="margin-top: 28px; padding-top: 18px; border-top: 1px solid var(--line-soft);">
            <a href="berita.php" class="btn btn-glass">&larr; Kembali ke Warta Rayon</a>
        </div>
    </article>
</main>

<footer>
    <div class="footer-inner">
        <span>&copy; 2026 <strong>PMII Rayon Dakwah</strong> &mdash; Komisariat UINSI Samarinda.</span>
        <span>Tangan Terkepal dan Maju ke Muka!</span>
    </div>
</footer>
<script src="assets/js/script.js"></script>
</body>
</html>

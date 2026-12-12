<?php
session_start();
require_once 'config/koneksi.php';
require_once 'config/logo.php';

$logoUrl = getRayonLogoPath('');
$beritaTerbaru = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC LIMIT 3");
$totalKader = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kader"))['total'];
$totalPengurus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kader WHERE status = 'Pengurus'"))['total'];
$totalSenior = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kader WHERE status = 'Senior/Alumni'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMII Rayon Dakwah — Komisariat UINSI Samarinda</title>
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
                    <img src="logo.jpeg" alt="Logo PMII Rayon Dakwah">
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
            <li><a href="index.php" class="active">Beranda</a></li>
            <li><a href="kader.php">Anggota &amp; Senior</a></li>
            <li><a href="berita.php">Warta Rayon</a></li>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <li><a href="admin/dashboard.php" class="btn-nav-login">Panel Admin</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-nav-login">Login Admin</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>

<section class="hero-wrap">
    <div class="glass-panel hero-glass">
        <div>
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                Fakultas Ushuluddin, Adab, dan Dakwah
            </div>
            <h2>Ruang Gerak, Kaderisasi, dan <span class="accent-cobalt">Warta Rayon Dakwah</span></h2>
            <p>Pangkalan data kader aktif maupun senior/alumni serta arsip kegiatan dan gagasan PMII Rayon Dakwah Komisariat UINSI Samarinda.</p>
            <div class="hero-actions">
                <a href="kader.php" class="btn btn-primary">Direktori Kader &amp; Senior</a>
                <a href="berita.php" class="btn btn-glass">Baca Warta Kegiatan</a>
            </div>
        </div>

        <aside class="hero-emblem-card">
            <div class="emblem-header">
                <div class="emblem-photo-box">
                    <?php if ($logoUrl): ?>
                        <img src="<?= htmlspecialchars($logoUrl); ?>" alt="Logo Rayon Dakwah">
                    <?php else: ?>
                        <span class="brand-logo-fallback">PMII</span>
                    <?php endif; ?>
                </div>
                <div>
                    <h3>PMII Rayon Dakwah</h3>
                    <p>Kom. UINSI Samarinda</p>
                </div>
            </div>
            <div class="metric-list">
                <div class="metric-pill">
                    <strong><?= $totalKader; ?></strong>
                    <span>Total Kader</span>
                </div>
                <div class="metric-pill">
                    <strong><?= $totalPengurus; ?></strong>
                    <span>Pengurus</span>
                </div>
                <div class="metric-pill">
                    <strong><?= $totalSenior; ?></strong>
                    <span>Senior</span>
                </div>
            </div>
        </aside>
    </div>
</section>

<main class="container">
    <div class="section-header">
        <div>
            <h3>Warta &amp; Agenda Terbaru</h3>
            <p>Catatan kegiatan organisasi, kaderisasi, dan tulisan kader Rayon Dakwah</p>
        </div>
        <a href="berita.php" class="btn btn-glass">Lihat Semua</a>
    </div>

    <div class="grid-3">
        <?php while ($row = mysqli_fetch_assoc($beritaTerbaru)): ?>
            <article class="glass-card">
                <?php if (!empty($row['gambar']) && file_exists('uploads/berita/' . $row['gambar'])): ?>
                    <img src="uploads/berita/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['judul']); ?>" class="card-thumb">
                <?php else: ?>
                    <div class="card-thumb-logo">
                        <?php if ($logoUrl): ?>
                            <img src="<?= htmlspecialchars($logoUrl); ?>" alt="Logo Rayon">
                        <?php endif; ?>
                        <span>PMII Rayon Dakwah</span>
                        <small>UINSI Samarinda</small>
                    </div>
                <?php endif; ?>

                <div class="card-body">
                    <div class="meta-line">
                        <span class="cat-pill"><?= htmlspecialchars($row['kategori']); ?></span>
                        <span>&bull;</span>
                        <span><?= date('d M Y', strtotime($row['tanggal'])); ?></span>
                    </div>
                    <h4><?= htmlspecialchars($row['judul']); ?></h4>
                    <p class="card-excerpt">
                        <?= htmlspecialchars(substr($row['isi'], 0, 120)); ?>...
                    </p>
                    <a href="detail_berita.php?id=<?= $row['id']; ?>" class="read-more">Baca selengkapnya &rarr;</a>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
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

<?php
session_start();
require_once 'config/koneksi.php';
require_once 'config/logo.php';

$logoUrl = getRayonLogoPath('');
$query = mysqli_query($conn, "SELECT * FROM kader ORDER BY FIELD(status, 'Senior/Alumni', 'Pengurus', 'Anggota'), angkatan ASC, nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggota &amp; Senior — PMII Rayon Dakwah</title>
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
            <li><a href="kader.php" class="active">Anggota &amp; Senior</a></li>
            <li><a href="berita.php">Warta Rayon</a></li>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <li><a href="admin/dashboard.php" class="btn-nav-login">Panel Admin</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-nav-login">Login Admin</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>

<main class="container">
    <div class="section-header">
        <div>
            <h3>Direktori Anggota, Pengurus &amp; Senior</h3>
            <p>Database kader dan alumni PMII Rayon Dakwah UINSI Samarinda</p>
        </div>
    </div>

    <div class="filter-bar">
        <input type="text" id="searchKader" placeholder="Cari nama, NIM, atau program studi..." style="flex: 1; min-width: 240px;">
        <select id="filterStatus">
            <option value="">Semua Status</option>
            <option value="Senior/Alumni">Senior/Alumni</option>
            <option value="Pengurus">Pengurus</option>
            <option value="Anggota">Anggota</option>
        </select>
    </div>

    <div class="table-glass">
        <table>
            <thead>
                <tr>
                    <th style="width: 56px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Angkatan</th>
                    <th>Status</th>
                    <th>Keterangan / Jabatan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                    <?php
                        $badgeClass = 'badge-anggota';
                        if ($row['status'] === 'Senior/Alumni') $badgeClass = 'badge-senior';
                        elseif ($row['status'] === 'Pengurus') $badgeClass = 'badge-pengurus';
                    ?>
                    <tr class="kader-row" data-status="<?= htmlspecialchars($row['status']); ?>">
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                        <td><?= htmlspecialchars($row['nim']); ?></td>
                        <td><?= htmlspecialchars($row['jurusan']); ?></td>
                        <td><?= htmlspecialchars($row['angkatan']); ?></td>
                        <td><span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($row['status']); ?></span></td>
                        <td><?= htmlspecialchars($row['jabatan']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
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

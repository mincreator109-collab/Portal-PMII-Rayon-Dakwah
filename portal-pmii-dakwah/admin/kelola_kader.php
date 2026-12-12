<?php
require_once 'auth_check.php';
require_once '../config/koneksi.php';
require_once '../config/logo.php';

$logoUrl = getRayonLogoPath('../');
$editData = null;

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM kader WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: kelola_kader.php?status=deleted");
    exit;
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM kader WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $editData = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $jurusan = trim($_POST['jurusan']);
    $angkatan = (int)$_POST['angkatan'];
    $status = $_POST['status'];
    $jabatan = trim($_POST['jabatan']);

    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = mysqli_prepare($conn, "UPDATE kader SET nama=?, nim=?, jurusan=?, angkatan=?, status=?, jabatan=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssissi", $nama, $nim, $jurusan, $angkatan, $status, $jabatan, $id);
        mysqli_stmt_execute($stmt);
        header("Location: kelola_kader.php?status=updated");
        exit;
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO kader (nama, nim, jurusan, angkatan, status, jabatan) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssiss", $nama, $nim, $jurusan, $angkatan, $status, $jabatan);
        mysqli_stmt_execute($stmt);
        header("Location: kelola_kader.php?status=added");
        exit;
    }
}

$daftarKader = mysqli_query($conn, "SELECT * FROM kader ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Kader &amp; Senior — PMII Rayon Dakwah</title>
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
                <span>Manajemen Kader &amp; Senior</span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="dashboard.php">Ringkasan</a></li>
            <li><a href="kelola_kader.php" class="active">Data Kader &amp; Senior</a></li>
            <li><a href="kelola_berita.php">Kelola Berita</a></li>
            <li><a href="../logout.php" class="btn-nav-login">Keluar</a></li>
        </ul>
    </div>
</header>

<main class="container">
    <div class="section-header">
        <div>
            <h3><?= $editData ? 'Ubah Data Kader / Senior' : 'Input Anggota atau Senior Baru'; ?></h3>
            <p>Lengkapi formulir berikut untuk menyimpan data ke database rayon</p>
        </div>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success">Data kader/senior berhasil disimpan.</div>
    <?php endif; ?>

    <div class="glass-form">
        <form method="POST">
            <input type="hidden" name="id" value="<?= $editData['id'] ?? ''; ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" required value="<?= htmlspecialchars($editData['nama'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" required value="<?= htmlspecialchars($editData['nim'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Program Studi (FUAD)</label>
                    <select name="jurusan" required>
                        <?php
                        $prodiList = ['Komunikasi dan Penyiaran Islam', 'Bimbingan dan Konseling Islam', 'Manajemen Dakwah', 'Pengembangan Masyarakat Islam', 'Ilmu Al-Quran dan Tafsir', 'Sistem Informasi','Informatika'];
                        foreach ($prodiList as $p):
                            $sel = (isset($editData['jurusan']) && $editData['jurusan'] === $p) ? 'selected' : '';
                        ?>
                            <option value="<?= $p; ?>" <?= $sel; ?>><?= $p; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tahun Angkatan</label>
                    <input type="number" name="angkatan" min="2000" max="2030" required value="<?= htmlspecialchars($editData['angkatan'] ?? date('Y')); ?>">
                </div>
                <div class="form-group">
                    <label>Status Keanggotaan</label>
                    <select name="status" required>
                        <?php
                        $statusList = ['Anggota', 'Pengurus', 'Senior/Alumni'];
                        foreach ($statusList as $s):
                            $sel = (isset($editData['status']) && $editData['status'] === $s) ? 'selected' : '';
                        ?>
                            <option value="<?= $s; ?>" <?= $sel; ?>><?= $s; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jabatan / Keterangan</label>
                    <input type="text" name="jabatan" required placeholder="Contoh: Ketua Rayon / Kader Mapaba" value="<?= htmlspecialchars($editData['jabatan'] ?? ''); ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= $editData ? 'Simpan Perubahan' : 'Simpan Data'; ?></button>
            <?php if ($editData): ?>
                <a href="kelola_kader.php" class="btn btn-glass">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-glass">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Angkatan</th>
                    <th>Status</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($daftarKader)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                        <td><?= htmlspecialchars($row['nim']); ?></td>
                        <td><?= htmlspecialchars($row['jurusan']); ?></td>
                        <td><?= htmlspecialchars($row['angkatan']); ?></td>
                        <td><?= htmlspecialchars($row['status']); ?></td>
                        <td><?= htmlspecialchars($row['jabatan']); ?></td>
                        <td style="white-space: nowrap;">
                            <a href="kelola_kader.php?edit=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                            <a href="kelola_kader.php?hapus=<?= $row['id']; ?>" class="btn btn-danger" onclick="return konfirmasiHapus('<?= htmlspecialchars($row['nama'], ENT_QUOTES); ?>')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="../assets/js/script.js"></script>
</body>
</html>

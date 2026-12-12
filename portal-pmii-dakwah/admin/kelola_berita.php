<?php
require_once 'auth_check.php';
require_once '../config/koneksi.php';
require_once '../config/logo.php';

$logoUrl = getRayonLogoPath('../');
$editBerita = null;
$errorUpload = "";
$uploadDir = "../uploads/berita/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

function prosesUploadGambar($fileInput, $uploadDir, &$errorUpload) {
    if (!isset($fileInput) || $fileInput['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($fileInput['error'] !== UPLOAD_ERR_OK) {
        $errorUpload = "Gagal mengunggah file gambar.";
        return false;
    }

    $maxSize = 2 * 1024 * 1024;
    if ($fileInput['size'] > $maxSize) {
        $errorUpload = "Ukuran foto maksimal 2MB.";
        return false;
    }

    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $fileInput['tmp_name']);
    finfo_close($finfo);
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];

    if (!in_array($ext, $allowedExt) || !in_array($mime, $allowedMime)) {
        $errorUpload = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
        return false;
    }

    $namaFileBaru = "berita_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
    if (move_uploaded_file($fileInput['tmp_name'], $uploadDir . $namaFileBaru)) {
        return $namaFileBaru;
    }

    $errorUpload = "Terjadi kesalahan saat menyimpan file foto.";
    return false;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $cek = mysqli_prepare($conn, "SELECT gambar FROM berita WHERE id = ?");
    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);
    $dataLama = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));

    if ($dataLama && !empty($dataLama['gambar']) && file_exists($uploadDir . $dataLama['gambar'])) {
        unlink($uploadDir . $dataLama['gambar']);
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM berita WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: kelola_berita.php?status=deleted");
    exit;
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM berita WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $editBerita = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $kategori = trim($_POST['kategori']);
    $penulis = trim($_POST['penulis']);
    $tanggal = $_POST['tanggal'];
    $isi = trim($_POST['isi']);
    $gambarLama = $_POST['gambar_lama'] ?? null;

    $hasilUpload = prosesUploadGambar($_FILES['gambar'] ?? null, $uploadDir, $errorUpload);

    if ($hasilUpload !== false) {
        if (!empty($_POST['id'])) {
            $id = (int)$_POST['id'];
            $namaGambarFinal = $gambarLama;

            if ($hasilUpload !== null) {
                $namaGambarFinal = $hasilUpload;
                if (!empty($gambarLama) && file_exists($uploadDir . $gambarLama)) {
                    unlink($uploadDir . $gambarLama);
                }
            }

            $stmt = mysqli_prepare($conn, "UPDATE berita SET judul=?, kategori=?, gambar=?, penulis=?, tanggal=?, isi=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssssi", $judul, $kategori, $namaGambarFinal, $penulis, $tanggal, $isi, $id);
            mysqli_stmt_execute($stmt);
            header("Location: kelola_berita.php?status=updated");
            exit;
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO berita (judul, kategori, gambar, penulis, tanggal, isi) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssssss", $judul, $kategori, $hasilUpload, $penulis, $tanggal, $isi);
            mysqli_stmt_execute($stmt);
            header("Location: kelola_berita.php?status=added");
            exit;
        }
    }
}

$daftarBerita = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Warta Rayon — PMII Rayon Dakwah</title>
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
                <span>Manajemen Publikasi Berita</span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="dashboard.php">Ringkasan</a></li>
            <li><a href="kelola_kader.php">Data Kader &amp; Senior</a></li>
            <li><a href="kelola_berita.php" class="active">Kelola Berita</a></li>
            <li><a href="../logout.php" class="btn-nav-login">Keluar</a></li>
        </ul>
    </div>
</header>

<main class="container">
    <div class="section-header">
        <div>
            <h3><?= $editBerita ? 'Sunting Artikel Berita' : 'Terbitkan Berita Baru'; ?></h3>
            <p>Unggah laporan kegiatan, kajian, atau opini kader beserta foto dokumentasi</p>
        </div>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success">Publikasi berita berhasil diperbarui.</div>
    <?php endif; ?>

    <?php if (!empty($errorUpload)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($errorUpload); ?></div>
    <?php endif; ?>

    <div class="glass-form">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $editBerita['id'] ?? ''; ?>">
            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($editBerita['gambar'] ?? ''); ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label>Judul Berita</label>
                    <input type="text" name="judul" required value="<?= htmlspecialchars($editBerita['judul'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="Organisasi" <?= (isset($editBerita['kategori']) && $editBerita['kategori'] === 'Organisasi') ? 'selected' : ''; ?>>Organisasi</option>
                        <option value="Kaderisasi" <?= (isset($editBerita['kategori']) && $editBerita['kategori'] === 'Kaderisasi') ? 'selected' : ''; ?>>Kaderisasi</option>
                        <option value="Kajian & Opini" <?= (isset($editBerita['kategori']) && $editBerita['kategori'] === 'Kajian & Opini') ? 'selected' : ''; ?>>Kajian &amp; Opini</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Penulis / Biro</label>
                    <input type="text" name="penulis" required value="<?= htmlspecialchars($editBerita['penulis'] ?? $_SESSION['admin_nama']); ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Terbit</label>
                    <input type="date" name="tanggal" required value="<?= htmlspecialchars($editBerita['tanggal'] ?? date('Y-m-d')); ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Foto Dokumentasi (JPG, PNG, WEBP — Maks. 2MB)</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" onchange="previewFoto(this)">
                <?php if (!empty($editBerita['gambar']) && file_exists('../uploads/berita/' . $editBerita['gambar'])): ?>
                    <div style="margin-top: 10px;">
                        <small style="color: var(--ink-soft); display: block; margin-bottom: 6px;">Foto terpasang saat ini:</small>
                        <img id="previewGambar" src="../uploads/berita/<?= htmlspecialchars($editBerita['gambar']); ?>" alt="Preview" style="max-height: 160px; border-radius: 10px;">
                    </div>
                <?php else: ?>
                    <img id="previewGambar" src="" alt="Preview Foto" style="display: none; max-height: 160px; margin-top: 10px; border-radius: 10px;">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Naskah Berita</label>
                <textarea name="isi" rows="7" required><?= htmlspecialchars($editBerita['isi'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><?= $editBerita ? 'Simpan Perubahan' : 'Terbitkan Berita'; ?></button>
            <?php if ($editBerita): ?>
                <a href="kelola_berita.php" class="btn btn-glass">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-glass">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Tanggal</th>
                    <th>Judul Berita</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($daftarBerita)): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['gambar']) && file_exists('../uploads/berita/' . $row['gambar'])): ?>
                                <img src="../uploads/berita/<?= htmlspecialchars($row['gambar']); ?>" alt="Foto" class="table-thumb">
                            <?php else: ?>
                                <span style="font-size: 0.8rem; color: var(--ink-soft);">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td><strong><?= htmlspecialchars($row['judul']); ?></strong></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td><?= htmlspecialchars($row['penulis']); ?></td>
                        <td style="white-space: nowrap;">
                            <a href="kelola_berita.php?edit=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                            <a href="kelola_berita.php?hapus=<?= $row['id']; ?>" class="btn btn-danger" onclick="return konfirmasiHapus('<?= htmlspecialchars($row['judul'], ENT_QUOTES); ?>')">Hapus</a>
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

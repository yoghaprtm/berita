<?php
// edit_berita.php - versi aman dan bebas error parse
include "koneksi.php";

// pastikan koneksi ada
if (!isset($conn) || !$conn) {
    die("Koneksi database gagal. Periksa koneksi di koneksi.php");
}

// ambil id dari query string dan pastikan integer
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID berita tidak valid.");
}
$id = (int) $_GET['id'];

// ambil data berita dengan prepared statement
$stmt = $conn->prepare("SELECT * FROM `berita` WHERE id_berita = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$berita = $res->fetch_assoc();
$stmt->close();

if (!$berita) {
    die("Berita dengan ID tersebut tidak ditemukan.");
}

// jika form disubmit -> proses update dengan prepared statement
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $judul   = trim($_POST['judul'] ?? '');
    $isi     = trim($_POST['isi'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? '');

    // validasi sederhana
    if ($judul === '') $errors[] = "Judul wajib diisi.";
    if ($isi === '')   $errors[] = "Isi berita wajib diisi.";
    if ($penulis === '') $errors[] = "Penulis wajib diisi.";
    // tanggal boleh dikosongkan, tapi kalau diisi coba validasi format YYYY-MM-DD
    if ($tanggal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $errors[] = "Format tanggal tidak valid (harus YYYY-MM-DD).";
    }

    if (empty($errors)) {
        $upd = $conn->prepare("UPDATE `berita` SET judul = ?, isi = ?, penulis = ?, tanggal = ? WHERE id_berita = ?");
        if (!$upd) {
            die("Prepare failed (update): " . $conn->error);
        }
        $upd->bind_param("ssssi", $judul, $isi, $penulis, $tanggal, $id);
        if ($upd->execute()) {
            $upd->close();
            // update $berita agar form menampilkan data terbaru
            $berita['judul'] = $judul;
            $berita['isi'] = $isi;
            $berita['penulis'] = $penulis;
            $berita['tanggal'] = $tanggal;
            // redirect ke daftar atau tetap di halaman — di sini kita tetap di halaman dan tampilkan pesan success
            $success = "Data berhasil diperbarui.";
        } else {
            $errors[] = "Gagal menyimpan perubahan: " . $upd->error;
            $upd->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Berita</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;padding:20px;background:#f5f5f5;color:#333}
        .box{max-width:800px;margin:0 auto;background:#fff;padding:18px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.05)}
        label{display:block;margin-top:10px;font-weight:600}
        input[type="text"], input[type="date"], textarea{width:100%;padding:8px;margin-top:6px;border:1px solid #ddd;border-radius:4px}
        button{margin-top:12px;padding:10px 14px;border:0;border-radius:6px;background:#2980b9;color:#fff;cursor:pointer}
        .error{background:#ffe6e6;color:#900;padding:8px;border-radius:4px;margin-bottom:10px}
        .success{background:#e6ffea;color:#065;padding:8px;border-radius:4px;margin-bottom:10px}
    </style>
</head>
<body>
<div class="box">
    <h2>Edit Berita</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Judul</label>
        <input type="text" name="judul" value="<?php echo htmlspecialchars($berita['judul'] ?? ''); ?>">

        <label>Isi Berita</label>
        <textarea name="isi" rows="8"><?php echo htmlspecialchars($berita['isi'] ?? ''); ?></textarea>

        <label>Penulis</label>
        <input type="text" name="penulis" value="<?php echo htmlspecialchars($berita['penulis'] ?? ''); ?>">

        <label>Tanggal (YYYY-MM-DD)</label>
        <input type="date" name="tanggal" value="<?php echo htmlspecialchars($berita['tanggal'] ?? ''); ?>">

        <button type="submit" name="update">Update</button>
        &nbsp; <a href="daftar_berita.php">Kembali ke daftar</a>
    </form>
</div>
</body>
</html>

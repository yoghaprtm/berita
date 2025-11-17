<?php
include "koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID berita tidak valid.");
}
$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM `berita` WHERE id_berita = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$berita = $res->fetch_assoc();
$stmt->close();

if (!$berita) {
    die("Berita tidak ditemukan.");
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $judul = trim($_POST['judul']);
    $isi   = trim($_POST['isi']);

    if ($judul === '') $errors[] = "Judul wajib diisi.";
    if ($isi === '')   $errors[] = "Isi berita wajib diisi.";

    if (empty($errors)) {
        $upd = $conn->prepare("UPDATE `berita` SET judul = ?, isi = ? WHERE id_berita = ?");
        $upd->bind_param("ssi", $judul, $isi, $id);

        if ($upd->execute()) {
            $success = "Data berhasil diperbarui.";
            $berita['judul'] = $judul;
            $berita['isi'] = $isi;
        } else {
            $errors[] = "Update gagal: " . $upd->error;
        }
        $upd->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Berita</title>
    <style>
        body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5;color:#333}
        .box{max-width:800px;margin:0 auto;background:#fff;padding:18px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.05)}
        label{display:block;margin-top:10px;font-weight:600}
        input[type="text"], textarea{width:100%;padding:8px;margin-top:6px;border:1px solid #ddd;border-radius:4px}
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
        <input type="text" name="judul" value="<?php echo htmlspecialchars($berita['judul']); ?>">

        <label>Isi Berita</label>
        <textarea name="isi" rows="8"><?php echo htmlspecialchars($berita['isi']); ?></textarea>

        <button type="submit" name="update">Update</button>
        &nbsp; <a href="daftar_berita.php">Kembali ke daftar</a>
    </form>
</div>
</body>
</html>

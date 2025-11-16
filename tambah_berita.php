<?php
include "koneksi.php";

if(isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $penulis = $_POST['penulis'];
    $tanggal = $_POST['tanggal'];

    $sql = "INSERT INTO berita (judul, isi, penulis, tanggal) VALUES ('$judul', '$isi', '$penulis', '$tanggal')";
    
    if($conn->query($sql) === TRUE){
        echo "<p style='color:green;'>Berita berhasil ditambahkan!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px; color: #333; }
        h2 { margin-bottom: 20px; color: #2c3e50; }
        a { text-decoration: none; color: #2980b9; margin-right: 10px; }
        a:hover { text-decoration: underline; }
        form { background-color: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 600px; margin-bottom: 30px; }
        input[type="text"], input[type="date"], textarea { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
        input[type="submit"] { padding: 10px 20px; border: none; background-color: #2980b9; color: white; border-radius: 5px; cursor: pointer; }
        input[type="submit"]:hover { background-color: #3498db; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; background-color: #fff; border-radius: 10px; overflow: hidden; }
        table th, table td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        table th { background-color: #2980b9; color: white; }
        table tr:hover { background-color: #f1f1f1; }
        .container { max-width: 1000px; margin: 0 auto; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Berita</h2>
    <form method="POST" action="">
        Judul: <input type="text" name="judul" required><br>
        Isi: <textarea name="isi" required></textarea><br>
        Penulis: <input type="text" name="penulis" required><br>
        Tanggal: <input type="date" name="tanggal" required><br>
        <input type="submit" name="submit" value="Tambah Berita">
    </form>
    <a href="daftar_berita.php">Lihat Semua Berita</a>
</div>
</body>
</html>
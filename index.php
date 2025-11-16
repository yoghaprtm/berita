<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Sekolah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            text-align: center;
            padding-top: 100px;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .menu {
            display: inline-block;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        a {
            display: block;
            background-color: #2980b9;
            color: white;
            padding: 10px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 5px;
            width: 200px;
            text-align: center;
        }

        a:hover {
            background-color: #3498db;
        }

        footer {
            margin-top: 50px;
            color: #888;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h1>📚 Sistem Berita Sekolah</h1>
    <div class="menu">
        <a href="daftar_berita.php">Lihat Daftar Berita</a>
        <a href="tambah_berita.php">Tambah Berita Baru</a>
    </div>
    <footer>
        <p> @<?php echo date("Y"); ?> SMKN6 JEMBER</p>
    </footer>
</body>
</html>
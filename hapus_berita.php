<?php
include "koneksi.php";

$id = intval($_GET['id']);

$sql = "DELETE FROM berita WHERE id_berita = $id";
$conn->query($sql);

header("Location: daftar_berita.php");
exit;
?>

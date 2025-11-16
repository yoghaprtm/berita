<?php
// daftar_berita.php - versi tahan banting terhadap nama kolom berbeda
include "koneksi.php";

// pastikan $conn tersedia
if (!isset($conn) || !$conn) {
    die("Koneksi database gagal. Periksa file koneksi.php");
}

// pastikan tabel 'berita' ada
$checkTable = $conn->query("SHOW TABLES LIKE 'berita'");
if (!$checkTable || $checkTable->num_rows === 0) {
    die("Tabel 'berita' tidak ditemukan di database.");
}

// ambil daftar kolom tabel
$cols = [];
$resCols = $conn->query("SHOW COLUMNS FROM `berita`");
if ($resCols) {
    while ($c = $resCols->fetch_assoc()) {
        $cols[] = $c['Field'];
    }
} else {
    die("Gagal memeriksa struktur tabel: " . $conn->error);
}

// fungsi bantu adaKolom
function adaKolom($candidates, $cols) {
    foreach ($candidates as $cand) {
        if (in_array($cand, $cols)) return $cand;
    }
    return null;
}

// tentukan kolom untuk ORDER BY (prioritas: tanggal fields, lalu id-like)
$orderCandidates = ['tanggal','tanggal_berita','date','created_at','tgl','waktu'];
$orderColumn = adaKolom($orderCandidates, $cols);
if (!$orderColumn) {
    // cari id-like kalau tidak ada kolom tanggal
    $orderColumn = adaKolom(['id','id_berita','no','kode'], $cols);
    // jika tetap null, kita tidak pakai ORDER BY
}

// tentukan kolom utama untuk tampilan
$idCol     = adaKolom(['id','id_berita','no','kode'], $cols) ?? $cols[0] ?? null;
$titleCol  = adaKolom(['judul','title','headline','nama'], $cols);
$contentCol= adaKolom(['isi','content','body','deskripsi','keterangan'], $cols);
$authorCol = adaKolom(['penulis','author','writer'], $cols);
$dateCol   = $orderColumn; // gunakan kolom yang dipakai untuk ORDER_BY bila itu tanggal-like

// persiapkan query SELECT
$sql = "SELECT * FROM `berita`";
if ($orderColumn) {
    // hanya tambahkan ORDER BY kalau kolom valid
    $sql .= " ORDER BY `" . $conn->real_escape_string($orderColumn) . "` DESC";
}

$result = $conn->query($sql);
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Berita</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:Arial,Helvetica,sans-serif;background:#f5f5f5;padding:20px;color:#333}
        .container{max-width:1000px;margin:0 auto}
        h2{margin-bottom:18px;color:#2c3e50}
        a{color:#2980b9;text-decoration:none;margin-right:10px}
        a:hover{text-decoration:underline}
        table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden}
        th,td{padding:12px;border-bottom:1px solid #e6e6e6;text-align:left;vertical-align:top}
        th{background:#2980b9;color:#fff}
        tr:hover{background:#f9fbff}
        .small{font-size:0.9rem;color:#666}
        .wrap-ellipsis{max-width:420px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    </style>
</head>
<body>
<div class="container">
    <h2>Daftar Berita</h2>
    <a href="tambah_berita.php">Tambah Berita Baru</a>
    <table>
        <tr>
            <th><?php echo htmlspecialchars($idCol ?? 'ID'); ?></th>
            <th><?php echo htmlspecialchars($titleCol ?? 'Judul'); ?></th>
            <th>Isi</th>
            <th><?php echo htmlspecialchars($authorCol ?? 'Penulis'); ?></th>
            <th><?php echo htmlspecialchars($dateCol ?? 'Tanggal'); ?></th>
            <th>Aksi</th>
        </tr>

        <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="6">Belum ada berita.</td></tr>
        <?php else: ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row[$idCol] ?? array_values($row)[0] ?? ''); ?></td>

                    <td><?php
                        if ($titleCol && isset($row[$titleCol])) {
                            echo htmlspecialchars($row[$titleCol]);
                        } else {
                            // cari field teks pertama selain id untuk jadi judul sementara
                            $found = '';
                            foreach ($row as $k=>$v){
                                if ($k === ($idCol ?? '')) continue;
                                if (is_string($v) && trim($v) !== '') { $found = $v; break; }
                            }
                            echo htmlspecialchars($found ?: '-');
                        }
                    ?></td>

                    <td class="wrap-ellipsis" title="<?php echo htmlspecialchars($row[$contentCol] ?? ''); ?>">
                        <?php
                            if ($contentCol && isset($row[$contentCol])) {
                                $isi = $row[$contentCol];
                            } else {
                                // fallback cari kolom teks terpanjang
                                $isi = '';
                                foreach ($row as $v) {
                                    if (is_string($v) && strlen($v) > strlen($isi)) $isi = $v;
                                }
                            }
                            $ringkas = mb_strlen($isi) > 200 ? mb_substr($isi,0,200).'...' : $isi;
                            echo htmlspecialchars($ringkas ?: '-');
                        ?>
                    </td>

                    <td class="small"><?php echo htmlspecialchars($row[$authorCol] ?? '-'); ?></td>

                    <td class="small"><?php
                        if ($dateCol && isset($row[$dateCol])) echo htmlspecialchars($row[$dateCol]);
                        else {
                            // coba format tanggal dari kolom yang terlihat seperti tanggal
                            $maybeDate = null;
                            foreach (['tanggal','date','created_at','tgl','waktu'] as $d) {
                                if (isset($row[$d])) { $maybeDate = $row[$d]; break; }
                            }
                            echo htmlspecialchars($maybeDate ?? '-');
                        }
                    ?></td>

                    <td>
                        <?php
                            // gunakan kolom id untuk link, jika tidak ada gunakan indeks pertama
                            $idForLink = $row[$idCol] ?? (array_values($row)[0] ?? '');
                            $idUrl = urlencode($idForLink);
                        ?>
                        <a href="edit_berita.php?id=<?php echo $idUrl; ?>">Edit</a> |
                        <a href="hapus_berita.php?id=<?php echo $idUrl; ?>" onclick="return confirm('Yakin ingin dihapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>

    </table>
</div>
</body>
</html>

<?php
$nama = $_GET['nama'];
$tempat = $_GET['tempat_lahir'];
$tgl = $_GET['tgl'];
$bln = $_GET['bln'];
$thn = $_GET['thn'];
$alamat = $_GET['alamat'];
$jk = $_GET['jk'];
$asal = $_GET['asal'];
$nilai = $_GET['nilai'];
?>

<html>
<head>
    <title>Hasil Pendaftaran Mahasiswa</title>
</head>
<body>
    <h1>Hasil Form Pendaftaran (Menggunakan GET)</h1>
    <p>Terima kasih <strong><?= htmlspecialchars($nama) ?></strong> sudah mengisi form pendaftaran.</p>
    <table>
        <tr><td>Nama Lengkap</td><td>: <?= htmlspecialchars($nama) ?></td></tr>
        <tr><td>Tempat Lahir</td><td>: <?= htmlspecialchars($tempat) ?></td></tr>
        <tr><td>Tanggal Lahir</td><td>: <?= htmlspecialchars($tgl) ?>-<?= htmlspecialchars($bln) ?>-<?= htmlspecialchars($thn) ?></td></tr>
        <tr><td>Alamat Rumah</td><td>: <?= htmlspecialchars($alamat) ?></td></tr>
        <tr><td>Jenis Kelamin</td><td>: <?= htmlspecialchars($jk) ?></td></tr>
        <tr><td>Asal Sekolah</td><td>: <?= htmlspecialchars($asal) ?></td></tr>
        <tr><td>Nilai UAN</td><td>: <?= htmlspecialchars($nilai) ?></td></tr>
    </table>
</body>
</html>
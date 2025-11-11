<?php
$saldo_awal = $_POST['saldo_awal'] ?? 0;
$bunga      = $_POST['bunga'] ?? 0;
$bulan      = $_POST['bulan'] ?? 0;

$saldo_akhir = $saldo_awal;

for ($i = 1; $i <= $bulan; $i++) {
    $saldo_akhir += ($saldo_akhir * ($bunga / 100));
}
?>
<html>
<head>
    <title>Hasil Saldo Akhir</title>
</head>
<body>
    <h1>Hasil Perhitungan Saldo Akhir</h1>
    <p>Saldo Awal: Rp <?= number_format($saldo_awal, 0, ',', '.') ?></p>
    <p>Bunga per Bulan: <?= $bunga ?>%</p>
    <p>Lama Tabungan: <?= $bulan ?> bulan</p>
    <p><strong>Saldo Akhir: Rp <?= number_format($saldo_akhir, 2, ',', '.') ?></strong></p>
</body>
</html>

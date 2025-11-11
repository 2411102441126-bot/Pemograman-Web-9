<?php
$jumlah = $_POST['jumlah'];
$pecahan = [100000, 50000, 20000, 5000, 100, 50];
$hasil = [];
$sisa = $jumlah;
foreach ($pecahan as $uang) {
    $hasil[$uang] = floor($sisa / $uang);
    $sisa = $sisa % $uang;
}
?>
<html>
<head>
    <title>Hasil Pecahan Uang</title>
</head>
<body>
    <h1>Hasil Pecahan Uang</h1>
    <p>Jumlah uang: Rp <?= number_format($jumlah, 0, ',', '.') ?></p>
    <table border="1" cellpadding="5">
        <tr>
            <th>Pecahan</th>
            <th>Jumlah Lembar</th>
        </tr>
        <?php foreach ($hasil as $uang => $lembar) { ?>
            <tr>
                <td>Rp <?= number_format($uang, 0, ',', '.') ?></td>
                <td><?= $lembar ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
<?php
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$sex = $_POST['sex'];
$job = $_POST['job'];
$status = $_POST['status'] ?? "Belum menikah";

echo "Nama: $nama<br>";
echo "Alamat: $alamat<br>";
echo "Jenis Kelamin: $sex<br>";
echo "Pekerjaan: $job<br>";
echo "Status: $status<br>";
?>

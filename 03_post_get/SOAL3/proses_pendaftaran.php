<html>
<head>
    <title>Form Pendaftaran Mahasiswa Baru</title>
</head>
<body>
    <h1>Form Pendaftaran Mahasiswa Baru</h1>
    <form method="post" action="proses_pendaftaran.php">
        <table>
            <tr>
                <td>Nama Lengkap</td>
                <td><input type="text" name="nama" value="Icha" required></td>
            </tr>
            <tr>
                <td>Tempat Lahir</td>
                <td><input type="text" name="tempat_lahir" value="Balikpapan" required></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>
                    <select name="tgl" required>
                        <option value="">-- Pilih Tanggal --</option>
                        <?php
                        for ($i = 1; $i <= 31; $i++) {
                            $selected = ($i == 15) ? "selected" : "";
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>

                    <select name="bln" required>
                        <option value="">-- Pilih Bulan --</option>
                        <?php
                        $bulan = array(
                            "", "Januari", "Februari", "Maret", "April", "Mei",
                            "Juni", "Juli", "Agustus", "September", "Oktober", 
                            "November", "Desember"
                        );

                        for ($i = 1; $i <= 12; $i++) {
                            $selected = ($i == 5) ? "selected" : "";
                            $nilai = ($i < 10) ? "0$i" : "$i";
                            echo "<option value='$nilai' $selected>{$bulan[$i]}</option>";
                        }
                        ?>
                    </select>

                    <select name="thn" required>
                        <option value="">-- Pilih Tahun --</option>
                        <?php
                        for ($i = 1980; $i <= 2006; $i++) {
                            $selected = ($i == 2006) ? "selected" : "";
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Alamat Rumah</td>
                <td><textarea name="alamat" rows="3" cols="30" required>Perum Bengkuring</textarea></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    <input type="radio" name="jk" value="Pria"> Pria
                    <input type="radio" name="jk" value="Wanita" checked> Wanita
                </td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td><input type="text" name="asal" value="SMK NEGERI 5" required></td>
            </tr>
            <tr>
                <td>Nilai UAN</td>
                <td><input type="text" name="nilai" value="90.5" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" value="Kirim">
                    <input type="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
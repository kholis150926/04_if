<!DOCTYPE html>
<html>
<head>
    <title>Perhitungan Upah Berdasarkan Golongan</title>
</head>
<body>

    <h1>Hitung Upah Karyawan Berdasarkan Golongan</h1>

    <form method="post" action="">
        <label for="jam_kerja">Masukkan Jumlah Jam Kerja Seminggu (Jam):</label>
        <input type="number" id="jam_kerja" name="jam_kerja" required min="0" placeholder="Contoh: 55">

        <label for="golongan">Pilih Golongan Karyawan:</label>
        <select id="golongan" name="golongan" required>
            <option value="">-- Pilih Golongan --</option>
            <option value="A">Golongan A</option>
            <option value="B">Golongan B</option>
            <option value="C">Golongan C</option>
            <option value="D">Golongan D</option>
        </select>
        
        <button type="submit">Hitung Upah</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $total_jam = $_POST["jam_kerja"];
        $golongan = $_POST["golongan"];

        if ($total_jam < 0 || empty($golongan)) {
            echo "Error: Mohon isi semua kolom dengan data yang valid.";
            exit;
        }
        $upah_normal_per_jam_golongan = [
            'A' => 4000,
            'B' => 5000,
            'C' => 6000,
            'D' => 7500
        ];

        $batas_jam_normal = 48;
        $upah_lembur_per_jam = 3000;
        
        $upah_normal_per_jam = $upah_normal_per_jam_golongan[$golongan];

        $upah_normal = 0;
        $upah_lembur = 0;
        $jam_lembur = 0;
        $jam_normal = 0;
        
        if ($total_jam <= $batas_jam_normal) {
            $jam_normal = $total_jam;
            $upah_normal = $jam_normal * $upah_normal_per_jam;
            
        } 
        else {
            $jam_normal = $batas_jam_normal;
            $jam_lembur = $total_jam - $batas_jam_normal;
            $upah_normal = $jam_normal * $upah_normal_per_jam;
            $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
        }
        $total_upah = $upah_normal + $upah_lembur;

        echo "<p>Hasil Perhitungan Upah</p>";
        echo "<tr><td> Golongan Karyawan </td><td>:</td><td>" .$golongan."</td></tr>";    
        echo "<tr><td> Upah Normal Per Jam </td><td>:</td><td>Rp" .$upah_normal_per_jam. "</td></tr>";
        echo "<tr><td> Jam Kerja Total </td><td>:</td><td>" .$total_jam. " jam </td></tr>";
        echo "<tr><td> Jam Normal </td><td>:</td><td>" .$jam_normal. " jam </td></tr>";
        echo "<tr><td> Upah Jam Normal </td><td>:</td><td>Rp" .$upah_normal. "</td></tr>";
        echo "<tr><td> Jam Lembur </td><td>:</td><td>" .$jam_lembur. " jam </td></tr>";
        echo "<tr><td> Upah Jam Lembur </td><td>:</td><td>Rp" .$upah_lembur. "</td></tr>";
        echo " Total Upah Mingguan: Rp " .$total_upah. "<br>";
    }
?>

</body>
</html>
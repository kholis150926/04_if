<!DOCTYPE html>
<html>
<head>
    <title>Perhitungan Upah Karyawan Honorer</title>
</head>
<body>
    <h1>Perhitungan Upah Mingguan Karyawan</h1>
    <form method="post" action="">
        <label for="jam_kerja">Masukkan Jumlah Jam Kerja Selama Seminggu (Jam):</label>
        <input type="number" id="jam_kerja" name="jam_kerja" required min="0" placeholder="Contoh: 50">
        <button type="submit">Hitung Upah</button>
    </form>

    <?php
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (($_POST["jam_kerja"]) && ($_POST["jam_kerja"])) {
            $total_jam = $_POST["jam_kerja"];
            $upah_normal_per_jam = 2000;
            $upah_lembur_per_jam = 3000;
            $batas_jam_normal = 48;
            $upah_normal = 0;
            $upah_lembur = 0;
            $jam_lembur = 0;
            $total_upah = 0;
            echo "<p>Detail Perhitungan</p>";
            echo "Jam Kerja Total: " .$total_jam. " jam <br>";

            if ($total_jam <= $batas_jam_normal) {
                $upah_normal = $total_jam * $upah_normal_per_jam;
                $total_upah = $upah_normal;
                
                echo "Jam Normal: " .$total_jam. "jam x Rp" .$upah_normal_per_jam. " = Rp" .$upah_normal."<br>";
                echo "Jam Lembur: 0 jam<br>";

            } 
            else {
                $jam_normal = $batas_jam_normal;
                $jam_lembur = $total_jam - $batas_jam_normal;
                $upah_normal = $jam_normal * $upah_normal_per_jam;
                $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
                $total_upah = $upah_normal + $upah_lembur;
                
                echo "Jam Normal (Maks. 48 jam): " .$jam_normal. " jam x Rp" .$upah_normal_per_jam, 0, ",", "." . " = Rp" .$upah_normal, 0, ",", ".". "<br>";
                echo "Jam Lembur: " .$jam_lembur. " jam x Rp" .$upah_lembur_per_jam, 0, ",", ".". " = Rp" .$upah_lembur, 0, ",", "." . "<br>";
            }

            echo '<hr>';
            echo "Total Upah yang Diterima: Rp" .$total_upah. "</span><br>";
            
        } else {
            echo "Error: Silakan masukkan input jam kerja yang valid.";
        }
    }
    ?>

</body>
</html>
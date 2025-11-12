<?php
$angkabln = date("n"); 
$is_kabisat = date("L"); 
$namabln = ""; 
$jumlah_hari = 0; 
switch ($angkabln)
{
    case 1:
    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        $namabln = date("F", mktime(0, 0, 0, $angkabln, 1)); 
        $jumlah_hari = 31;
        break;
    case 4:
    case 6:
    case 9:
    case 11:
        $namabln = date("F", mktime(0, 0, 0, $angkabln, 1));
        $jumlah_hari = 30;
        break;
    case 2:
        $namabln = "Februari";
        if ($is_kabisat == 1) {
            $jumlah_hari = 29; 
        } else {
            $jumlah_hari = 28;
        }
        break;
}

echo "<h2>Informasi Bulan Saat Ini</h2>";
echo "Bulan sekarang adalah: " . $namabln . "<br>";
echo "Jumlah hari dalam bulan " . $namabln . " adalah: " . $jumlah_hari . " hari";

if ($angkabln == 2) {
    echo " (Tahun ini " . ($is_kabisat == 1 ? "adalah Tahun Kabisat)" : "bukan Tahun Kabisat)");
}

?>
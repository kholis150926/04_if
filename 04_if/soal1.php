<!DOCTYPE html>
<html>
<head>
    <title>Pengecek Tahun Kabisat</title>
</head>
<body>
<h1>Cek Tahun Kabisat</h1>
    <form method="post" action="">
        <label for="tahun">Masukkan Tahun:</label>
        <input type="number" id="tahun" name="tahun" required min="1" 
               placeholder="Contoh: 2024">
        <button type="submit">Cek Kabisat</button>
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (($_POST['tahun']) && ($_POST['tahun'])) {
            $tahun = $_POST['tahun'];

            $isKabisat = false;
            
            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
                $isKabisat = true;
            }

            echo "Tahun yang dicek: " .$tahun . "<br>";

            if ($isKabisat) {
                echo "Hasil: Tahun ".$tahun. " adalah Tahun Kabisat";
            } 
            else {
                echo "Hasil: Tahun " .$tahun . " Bukan Tahun Kabisat";
            }
        } 
        else {
            echo "Error: Silakan masukkan input tahun yang valid.";
        }
    }
    ?>
</body>
</html>
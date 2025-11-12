<html>
    <head>
        <title> menx\cari bilangan terbesar dari 3 bilangan</title>
    </head>
    <body>
    <h1>mencari bilangan terbesar dari 3 bilangan</h1>

    <?php
    $bilangan1 = $_POST["bil1"];
    $bilangan2 = $_POST["bil2"];
    $bilangan3 = $_POST["bil3"];

    if ($bilangan1 > $bilangan2) 
        $maxsementara = $bilangan1;
    else 
        $maxsementara = $bilangan2;

    if ($bilangan3 > $maxsementara) 
        $maxakhir = $bilangan3;
    else 
        $maxakhir = $maxsementara;

    echo "<p> nilai maksimum dari ".$bilangan1. ",".$bilangan2.", dan ".$bilangan3." adalah :".$maxakhir."</p>";

    if (($bilangan1 > $bilangan2) && ($bilangan1 > $bilangan3))
        $maxakhir = $bilangan1;
    else 
        if (($bilangan2 > $bilangan1) && ($bilangan2 > $bilangan3))
            $maxakhir = $bilangan2;
        else
            if (($bilangan3 > $bilangan1) && ($bilangan3 > $bilangan2)) 
                $maxakhir = $bilangan3; 
    echo "<p> nilai maksimum dari ".$bilangan1. ",".$bilangan2.", dan ".$bilangan3." adalah :".$maxakhir."</p>";

    if ($bilangan1 > $bilangan2) 
    {
        if ($bilangan1 > $bilangan3)
            $maxakhir = $bilangan1;
        else
            $maxakhir = $bilangan3;
    } 
    else 
        {
        if ($bilangan2 > $bilangan3)
            $maxakhir = $bilangan2; 
        else 
            $maxakhir = $bilangan3;
    }
    echo "<p> nilai maksimum dari ".$bilangan1. ",".$bilangan2.", dan ".$bilangan3." adalah :".$maxakhir."</p>";

    ?>
    </body>
</html>
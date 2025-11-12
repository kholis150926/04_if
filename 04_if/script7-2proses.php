<html>
    <head>
        <title>mencari status bilangan</title>
    </head>
    <body>
    <h1>mencari status bilangan</h1>

    <?php
    $bilangan = $_POST['bil'];

    if ($bilangan > 0) 
        echo "<p> bilangan ".$bilangan." adalah bilangan positif </p>";
    else
        if ($bilangan < 0) 
        echo "<p> bilangan ".$bilangan." adalah bilangan negatif </p>";
    else 
        echo "<p> bilangan ".$bilangan." adalah nol </p>";

    // cara kedua
    if ($bilangan > 0)
        $status = "positif";
    else
        if ($bilangan < 0)
            $status = "negatif";
        else
            $status = "nol";
    echo "<p> bilangan ".$bilangan." adalah bilangan ".$status."</p>";
    ?>
    </body>
</html>
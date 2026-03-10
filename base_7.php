<?php
$a = $_GET['data'];
?>
<html>
    <head>
        <title>belajar isset</title>
    </head>
    <body>
        <h1>
            <?php
            // jika belum di atur data, maka "tidak ada data"
            // ! = kebalikan
            // am i girl? !yes

            // isset = mengembalikan nilai bener atau salah (apakah sudah di set variablenya atau tidak)
            if(!isset($a)){
                echo "Belum ada datanya";
            }else{
                echo $a;
            }
            ?>
        </h1>
        <form action="" method="GET">
        <label>Nama</label>
        <input type="text" name="data">
        <input type="submit" value="kirim">
        </form>
    </body>
</html>
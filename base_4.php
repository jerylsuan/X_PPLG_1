<html>
    <head>
        <title>logika</title>
    </head>
    <body>
        <?php
        $umur = 18;
        // 17 tahu keatas (dapat ktp)
        // dibawah 17 tahun (ga dapat ktp)

        if ($umur >= 17){
            echo "umur anda sesuai, boleh dapat babi gratis";
        }else if ($umur < 17){
            echo "umur anda belum sesuai gak boleh dapat babi";
        }else{
            echo "salah input mas";
        }
        ?>

    </body>
</html>
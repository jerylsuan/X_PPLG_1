<?php

// $a = 9;
// Ternary Operator
// echo ($a == 10) ? "angka sepuluh" : "bukan angaka sepuluh";



// if($a == 10){
//     echo "angka sepuluh";
// }else{
//     echo "bukan angka sepuluh";
// }

$rp = $dollar = $baht = $yen = 0;

function cek_data($data){
    return (isset($_GET[$data]) == TRUE) ? ($_GET[$data] == NULL) ? 0 : $_GET[$data] : 0;
}


// fungsi
function konversi_rp($rupiah){
    global $rp, $dollar, $baht, $yen;
    $rp = $rupiah;
    $dollar = $rupiah * 0.000059;
    $baht = $rupiah * 0.0018;
    $yen = $rupiah * 0.0093;
}

function konversi_dl($dollar){
    global $rp, $baht, $yen, $dl;
    $rp = $dollar * 16.958;
    $dl = $dollar;
    $baht = $dollar * 30.99;
    $yen = $dollar * 157.94;

    $GLOBALS['dollar'] = $dollar;
}


function konversi_bt($baht){
    global $rp, $dollar, $yen, $bt;
    $rp = $baht * 543.79;
    $dollar = $baht * 0.032;
    $bt = $baht;
    $yen = $baht * 5.07;

    $GLOBALS['baht'] = $baht;
}

function konversi_y($yen){
    global $rp, $dollar, $baht, $y;
    $rp = $yen * 107.23;
    $dollar = $yen * 0.0063;
    $baht = $yen * 0.02;
    $y = $yen;

    $GLOBALS['yen'] = $yen;
}


// logika
if (cek_data("dor") == "rp"){
    konversi_rp(cek_data("rupiah"));
}
    if (cek_data("dor") == "dl") {
        konversi_dl(cek_data("dollar"));
    }
        if (cek_data("dor") == "bt") {
            konversi_bt(cek_data("baht"));
        }
            if (cek_data("dor") == "y") {
                konversi_y(cek_data("yen"));
            }

?>
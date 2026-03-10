<?php
function cek_data($data){
    return (isset($_POST[$data]) == TRUE) ? ($_POST[$data] == NULL) ? 0 : $_POST[$data] : 0;
}

function db(){
    // pake fungsi mysqli
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "buah"
    );
    if($koneksi->connect_errno == 1){
        return $koneksi->connect_error;
    }else{
        return $koneksi;
    }
}

function tambah($username,$password,$email){
    $query = "INSERT INTO user_toko VALUES(NULL,'$username','$password','$email')";
    mysqli_query(db(),$query);
    ?>
    <script>
        alert("Akun telah ditambah! siap untuk JUDIII");
    </script>
    <?php
}

$dor = cek_data("dor");

if($dor == "Daftar"){
    tambah(
        cek_data("user"),
        cek_data("pass"),
        cek_data("email")
    );
}


?>
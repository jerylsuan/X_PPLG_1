<?php
function cek_data($data){
    return (isset($_GET[$data]) == TRUE) ? ($_GET[$data] == NULL) ? 0 : $_GET[$data] : 0;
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

function tampil(){
    $query = "SELECT * FROM keranjang";
    // koneksinya, perintahnya
    $data = mysqli_query(db(), $query);
    return $data;
}

function tambah($data){
    $query = "INSERT INTO keranjang VALUES(NULL,'$data')";
    mysqli_query(db(),$query);
    ?>
    <script>
        alert("Data telah ditambah!");
    </script>
    <?php
}

function rubah($id, $data_baru){
    $query = "UPDATE keranjang SET nama = '$data_baru' WHERE ID_buah = '$id' ";
    $data = mysqli_query(db(), $query);
    ?>
    <script>
        alert("Data Telah Dirubah");
        location.href = "index1.php";
    </script>
    <?php
}

if(cek_Data("dor") == "kirim"){
    tambah(cek_data("buah"));
}

?>
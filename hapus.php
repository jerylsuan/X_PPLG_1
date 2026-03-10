<?php
include 'fungsi1.php';

function hapus($data) {
    $query = "DELETE FROM keranjang WHERE ID_buah = '$data' ";
    mysqli_query(db(), $query);
}

hapus(cek_data("ID_buah"));

?>
<script>
    alert("Data telah dihapus!");
    location.href="index1.php";
</script>
<?php


?>
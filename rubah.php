<?php 
include 'fungsi1.php'; 

// mengambil idnya
$id = cek_data("ID_buah");

// cari identitasnya
$query = "SELECT * FROM keranjang WHERE ID_buah = '$id' ";

// menyambungkan sql dengan PHP
$data = mysqli_query(db(), $query);

// mengambil nama
$nama = mysqli_fetch_assoc($data);
?>
<html>
<head>
    <title>Rubah</title>
</head>
<body>
    <h1>Update data</h1>
    <form action="" method="get">
        <label>Buah Terbaru</label>
        <select name="buah_upt" id="">
            <!-- posisi foreach -->
            <option value="">anjing</option>
            <option value="">kucing</option>
            <option value="">kelinci</option>
            <!-- posisi foreach -->
        </select>
        <input type="text" name="buah_upt" placeholder="<?= $nama['nama']; ?>">
        <input type="submit" name="dor" value="rubah">
    </form>
</body>
</html>
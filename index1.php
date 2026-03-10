<?php include 'fungsi1.php';?>
<html>
<head>
    <title>yaudah</title>
</head>
<body>
    <h1>Keranjang Buah</h1>
    <form action="" method="get">
        <label>nama buah</label>
        <input type="text" name="buah">
        <input type="submit" name="dor" value="kirim">
    </form>
    <a href="index1.php">
        <button>
            bershikan
        </button>
    </a>
    <hr>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama buah</th>
            <th colspan="2" >Aksi</th>
        </tr>
    <?php 
    $num = 1;
    foreach(tampil() as $z){
        ?>
    <tr>
        <td><?= $num; ?></td>
        <td><?= $z['nama']; ?></td>x
        <td><a href="hapus.php?ID_buah=<?= $z['ID_buah']; ?>">hapus</a></td>
        <td><a href="rubah.php?ID_buah=<?= $z['ID_buah']; ?>">rubah</a></td>
    </tr>    
    <?php
        $num++;
        } ?>
    </table>
</body>
</html>
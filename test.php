<?php include'o.php' 
$query = 'SELECT * FROM keranjang';
$data = mysqli_query(db(), $query);
?>
<html>
<head>
    <title>Document</title>
</head>
<body>
    <select name="" id="">
        <!-- <option value=""></option> -->
        <?php 
        foreach($data as $x){
        
            }
            ?>
    </select>
</body>
</html>
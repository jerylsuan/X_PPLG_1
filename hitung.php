<?php

$a = $_GET['input1'];
$b = $_GET['input2'];

?>
<html>
    <head>
        <title>hasil</title>
    </head>
    <body>
       <h1 style="color:red;">pertambahan</h1>
        <p><?php echo "$a + $b =" . ($a + $b);?></p>
        <h1 style="color:ocean;">pengurangan</h1>
        <p><?php echo "$a - $b =" . ($a - $b);?></p>
        <h1 style="color:gray;">perkalian</h1>
        <p><?php echo "$a x $b =" . ($a * $b);?></p>
        <h1 style="color:darkgrey;">pembagian</h1>
        <p><?php echo "$a / $b =" . ($a / $b);?></p>
    </body>
</html>
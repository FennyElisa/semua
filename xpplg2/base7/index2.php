<?php

function cek_data($data){
    // jika isset sudah bener maka kembalikan nilainya lainya, kembalikan "belum ada umurnya"
    if(isset($_GET[$data]) == true){
       echo $_GET[$data];
    }else{
       echo"belum ada umur";
}
}
?>
<html>
    <head>
        <title>cek umur</title>
    </head>
    <body>
        <form action=""method="get">
            <label>umur</label>
            <input type="number" name="umur">
            <input type="submit" value="cek umur">
        </form>
        <h1>
            <?php
            cek_data('umur')
            ?>
        </h1>
    </body>
</html>
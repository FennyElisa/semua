<?php
function cek_data($data){
    // jika isset sudah bener maka kembalikan nilainya, lainnya, kembalikan "belum ada umursnya"
    if(isset($_GET[$data]) == true){
            echo $_GET[$data];
        }else{
            echo "Belum ada umurnya!";
        }
}
?>
<html>
    <head>
        <title>Cek Umur</title>
    </head>
    <body>
        <form action="" method="get">
            <label>Umur</label>
            <input type="number" name="umur">
            <input type="submit" value="Cek Umur">
        </form>
        <h1><?php cek_data('umur')?></h1>
    </body>
</html>
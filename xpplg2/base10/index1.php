<?php
include 'sytsem.php' //include mencegah app jalanjika ada error;
?>
<?php // require mau error mau engga tetap jalan appnya ?>

<html>
    <head>
        <title> luas segitiga</title>
    </head>
    <body>
        <h1>alas = <?= cek_data("alas");?></h1>
        <h1>tinggi = <?= cek_data("tinggi");?></h1>
        <h1>hasil = <?= luas_segitiga("alas","tinggi");?></h1>
        <hr>
        <form action="" method="get">
            <label> alas </label>
            <input type="number" name="alas">
            <label> tinggi </label>
            <input type="number" name="tinggi">
            <input type="submit" value="Hasil">
        </form>
        <a href="index.php">
            <button>back</button>
        </a>
    </body>
    </html>
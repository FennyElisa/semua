<?php
include 'sytsem.php';
?>

<html>
    <head>
        <title> luas persegi</title>
    </head>
    <body>
        <h1>sisi = <?= cek_data("sisi");?></h1>
        <h1>hasil = <?= luas_persegi("sisi");?></h1>
        <hr>
        <form action="" method="get">
            <label> sisi </label>
            <input type="number" name="sisi">
            <input type="submit" value="Hasil">
        </form>
        <a href="index.php">
            <button>back</button>
        </a>
    </body>
    </html>
<?php
include 'sytsem.php';
?>

<html>
    <head>
        <title> luas persegi</title>
    </head>
    <body>
        <h1>r = <?= cek_data("r");?></h1>
        <h1>hasil = <?= luas_lingkaran("r");?></h1>
        <hr>
        <form action="" method="get">
            <label>jari jari </label>
            <input type="number" name="r">
            <input type="submit" value="Hasil">
        </form>
        <a href="index.php">
            <button>back</button>
        </a>
    </body>
    </html>
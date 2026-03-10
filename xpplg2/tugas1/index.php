<?php include 'kalkulasi.php';  ?>
<html>
<head>
    <title>konversi suhu</title>
</head>
<body>
    <h1>celcius : <?= $c ?> <span>c</span></h1>
    <h1>farenheit : <?= $f ?> <span>f</span></h1>
    <h1>kelvin : <?= $k ?> <span>k</span></h1>
    <h1>reamur : <?= $r ?> <span>r</span></h1>
<form method="get">
    <label>Celcius</label>
    <input type="number" name="celcius">
    <input type="submit" name="dor" value="hitung_c">
    <br>
    <label>Fahrenheit</label>
    <input type="number" name="farenheit">
    <input type="submit" name="dor" value="hitung_f">
    <br>
    <label>Kelvin</label>
    <input type="number" name="kelvin">
    <input type="submit" name="dor" value="hitung_k">
    <br>
    <label>Reamur</label>
    <input type="number" name="reamur">
    <input type="submit" name="dor" value="hitung_r">
</form>
    <a href="index.php">
        <button>bersihin</button>
        </a>
</body>
</html>
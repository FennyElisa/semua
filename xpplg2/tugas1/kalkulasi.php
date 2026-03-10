<?php
$c = $f = $k = $r = "";

if (isset($_GET['dor'])) {
    $dorr = $_GET['dor'];

    if ($dorr == "hitung_c") {
        $c = $_GET['celcius'];
        $f = ($c * 9/5) + 32;
        $k = $c + 273.15;
        $r = 4/5 * $c;
    }

    elseif ($dorr == "hitung_f") {
        $f = $_GET['faranheit'];
        $c = ($f - 32) * 5/9;
        $k = $c + 273.15;
        $r = 4/5 * $c;
    }

    elseif ($dorr == "hitung_k") {
        $k = $_GET['kelvin'];
        $c = $k - 273.15;
        $f = ($c * 9/5) + 32;
        $r = 4/5 * $c;
    }

    elseif ($dorr == "hitung_r") {
        $r = $_GET['reamur'];
        $c = 5/4 * $r;
        $f = ($c * 9/5) + 32;
        $k = $c + 273.15;
    }
}
?>
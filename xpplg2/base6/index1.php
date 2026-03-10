<?php
// fungsi nama (parameter)
function best_momen(){
    echo "hidup";
}

function best_of_month($bulan){
    echo $bulan, "adalah bulan terbaik";
}
// parameter bisa lebih dari 1
function tambah($a, $b){
    echo $a, "+",$b, "=",($a+$b);
}
?>

<html>
<head>
    <title>function ajah</title>
</head>
<body>
    <h1><?php best_momen(); ?></h1>
    <h1><?php best_of_month("maret "); ?></h1>
    <h1><?php tambah(5,5); ?></h1>
</body>
</html>
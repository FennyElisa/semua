<?php
// looping for using list
$sayur = ["jagung","asem","melinjo","labu siam"];
// tampilkan

// for (start from, boolean, step)
for ($a = 0; $a <= 3; $a++){
    echo $sayur[$a];    
}
// foreach (terget as alias)
foreach($sayur as $a){
    echo $a;
    echo "<br>";
}
?>
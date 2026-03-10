<?php 
include 'proses.php';

$query = "SELECT * FROM sayur WHERE id_sayur=" . cek_data("id");
$data = mysqli_query(db(), $query);
$x = mysqli_fetch_assoc($data);
?>
<html>
<head>
    <title>Document</title>
</head>
<body>
    <h1>Rubah Sayur</h1>
    <h2>Pastikan nama sayurnya benar</h2>

    <form action="" method="GET">
        <label>Rubah Sayur</label>
        <input type="hidden" name="id" value="<?= $x['id_sayur']; ?>">
        <input type="text" name="rubah_sayur" placeholder="<?= $x['nama']; ?>">
        <input type="submit" name="dor" value="rubah">
    </form>
</body>
</html>
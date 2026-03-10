<?php include 'proses.php' ?>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        <title>CRUD Function</title>
    </head>
    <style>
        
    </style>
    <body>
        <table>
        </table>

        <h1 id="tmbh">Tambah sayur</h1>
        <form action="" method="GET">
            <label>Sayur</label>
            <input type="text" name="sayur" id="gtw" placeholder="FENNY JELEKKK">
            <input type="submit" name="dor" value="Tambah" id="gtw2">
        </form>

        <a href="index.php" id="R">
            <button></button>
        </a>

        <hr>

        <h1>Daftar Sayur</h1>
        <table border="1">
            <tr id="tara">
                <th>No</th>
                <th>Nama Sayur</th>
                <th colspan="2">Aksi</th>
            </tr>

            <?php 
            $num = 1;
            foreach(tampil() as $data){
            ?>
            <tr>
                <td><?= $num; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><a href="hapus.php?id=<?= $data['id_sayur']; ?>">Hapus</a></td>
                <td><a href="rubah.php?id=<?= $data['id_sayur']; ?>">Rubah</a></td>
            </tr>
            <?php
                $num++;
            }
            ?>
        </table>
        
    </body>
</html>
<?php
// include = ambil file php, dari mulai variabel
// sampai outputnya

include 'db.php';
// mysqli_query = berguna untuk memangil data sesuai perintah
$data = mysqli_query(
    $db_connect,
    "SELECT * FROM jadwal"
);

var_dump($data);
?>

<html>
    <head>
        <title> guru kesayangan </title>
    </head>
    <body>
        <h1>Daftar Guru</h1>
        <a href="tambah.php">tambah data</a>
        <table border=1>
            <tr>
                <th>no</th>
                <th>matpel</th>
                <th>nama guru</th>
                <th>hari</th>
                </tr>
            <?php
            foreach ($data as $x){
                ?>
                <tr>
                    <td><?= $x["no"]?></td>
                    <td><?= $x["mata_pelajaran"]?></td>
                    <td><?= $x["nama_grup"]?></td>
                    <td><?= $x["hari"]?></td>
            </tr>
            <?php
            };
            ?>
        </table>
    </body>
</html>
<?php
function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root", 
        "bioskop"
    );

    if ($koneksi == false) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
    
    return $koneksi;
}

$koneksi = db();

function getBookedSeats($conn) {
    $booked_seats = [];
    $query = "SELECT nomor_kursi FROM booking_details";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $booked_seats[] = $row['nomor_kursi'];
        }
    }
    return $booked_seats;
}
?>
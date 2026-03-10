<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit_booking'])) {
    
    if (isset($_POST['seats']) && !empty($_POST['seats'])) {
        $seats = $_POST['seats'];
        $count = 0;
        $user_email = $_SESSION["email"]; 
        $stmt = $koneksi->prepare("INSERT INTO booking_details (nomor_kursi, user_email) VALUES (?, ?)");
        
        foreach ($seats as $s) {
            $stmt->bind_param("ss", $s, $user_email);
            if ($stmt->execute()) {
                $count++;
            }
        }

        $stmt->close();

        echo "<script>
                alert('Berhasil memesan $count kursi!');
                window.location.href = 'pilih_kursi.php';
              </script>";
        exit();

    } else {
        echo "<script>
                alert('Pilih kursi minimal satu!');
                window.location.href = 'pilih_kursi.php';
              </script>";
        exit();
    }
} else {
    header("Location: pilih_kursi.php");
    exit();
}
?>

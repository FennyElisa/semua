<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php'; 

$booked_seats = getBookedSeats($koneksi); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursi - Bios QQkop</title>
    <style>
        body { 
            background-color: #1a1a1a; 
            color: #fff; 
            font-family: 'Segoe UI', 
            sans-serif; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }

        .container { 
            width: 90%;
            max-width: 600px; 
            margin: 40px auto; 
            padding: 25px; 
            background: #262626; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
        }

        .screen { 
            height: 8px; 
            width: 100%; 
            background: #fff; 
            margin-bottom: 10px; 
            border-radius: 5px; 
            box-shadow: 0 8px 20px rgba(255,255,255,0.15); 
        }

        .screen-text { 
            text-align: center; 
            color: #666; 
            font-size: 12px; 
            letter-spacing: 5px; 
            margin-bottom: 40px; 
        }

        .seat-grid { 
            display: grid; 
            grid-template-columns: repeat(8, 1fr); 
            gap: 10px; 
            margin-bottom: 30px; 
        }

        .seat { 
            width: 100%; 
            aspect-ratio: 1/1; 
            background: #444; 
            border-radius: 6px; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 11px; 
            font-weight: bold; 
            transition: 0.2s; 
            border-bottom: 3px solid #222; 
        }

        .seat.available:hover { 
            background: #555; 
            transform: scale(1.05); 
        }

        .seat.selected { 
            background: #bf9fd2 important; 
            color: #000; 
            border-bottom-color: #9a7eb1; 
        }

        .seat.occupied { 
            background: #c0392b; 
            cursor: not-allowed; 
            opacity: 0.4; 
            border-bottom: none; 
        }

        .btn-checkout { 
            width: 100%; 
            padding: 15px; 
            background: #bf9fd2; 
            border: none; 
            border-radius: 8px; 
            font-weight: bold; 
            cursor: pointer; 
            font-size: 16px; 
            color: #1a1a1a; 
            transition: 0.3s; 
        }

        .btn-checkout:hover { 
            background: #d7a6bf; 
        }

        .legend { 
            display: flex; 
            justify-content: space-around; 
            margin-bottom: 20px; 
            font-size: 12px; 
        }

        .legend-item { 
            display: flex; 
            align-items: center; 
            gap: 5px; 
        }

        .dot { 
            width: 12px; 
            height: 12px; 
            border-radius: 2px; 
        }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align:center; margin-top:0;">PILIH KURSI</h2>
    
    <div class="legend">
        <div class="legend-item">
            <div class="dot" style="background: #444;">
            </div> Tersedia</div>
        <div class="legend-item">
            <div class="dot" style="background: #bf9fd2;">
            </div> Dipilih</div>
        <div class="legend-item">
            <div class="dot" style="background: #c0392b;">
            </div> Terisi</div>
    </div>

    <div class="screen"></div>
    <div class="screen-text">LAYAR BIOSKOP</div>

    <form action="proses_simpan.php" method="POST">
        <div class="seat-grid">
            <?php
            $rows = ['A', 'B', 'C', 'D', 'E', 'F'];
            foreach ($rows as $row) {
                for ($i = 1; $i <= 16; $i++) {
                    $seatCode = $row . $i;
                    $isBooked = in_array($seatCode, $booked_seats);
                    $class = $isBooked ? 'occupied' : 'available';
                    $disabled = $isBooked ? 'disabled' : '';
                    
                    echo "
                    <label class='seat $class'>
                        <input type='checkbox' name='seats[]' value='$seatCode' style='display:none' $disabled>
                        $seatCode
                    </label>";
                }
            }
            ?>
        </div>
        <button type="submit" name="submit_booking" class="btn-checkout">KONFIRMASI PEMESANAN</button>
    </form>
</div>  

<script>
    const inputs = document.querySelectorAll('.seat.available input');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            if(this.checked) {
                this.parentElement.classList.add('selected');
            } else {
                this.parentElement.classList.remove('selected');
            }
        });
    });
</script>
</body>
</html>
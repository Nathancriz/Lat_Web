<?php
include 'koneksi.php'; 

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Tracking Status | EXPRESSGO</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css'>
    <style>
        body {
            background-color: #0A192F;
            color: white;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .tracking-card {
            background: #112240;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            max-width: 500px;
            width: 90%;
            border-top: 5px solid #FF6600;
        }
        .status-badge {
            background: rgba(255, 102, 0, 0.1);
            color: #FF6600;
            padding: 15px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 1.2rem;
            margin: 25px 0;
            border: 1px solid rgba(255, 102, 0, 0.3);
            display: block;
        }
        .info-label {
            color: #8892b0;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 1.1rem;
            margin-bottom: 15px;
            font-weight: 500;
        }
        .btn-back {
            background: transparent;
            border: 1px solid #FF6600;
            color: #FF6600;
            transition: 0.3s;
            border-radius: 8px;
            padding: 10px 25px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .btn-back:hover {
            background: #FF6600;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>";

if (isset($_GET['no_resi']) && !empty($_GET['no_resi'])) {
    $no_resi = mysqli_real_escape_string($conn, $_GET['no_resi']);
    $query = "SELECT * FROM pengiriman WHERE no_resi = '$no_resi'";
    $result = mysqli_query($conn, $query);

    echo "<div class='tracking-card text-center'>";

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        
        // Random Status Array
        $statuses = ["Dalam Pengiriman", "Sedang di Gudang Sortir", "Paket Sudah Sampai", "Kurir Menuju Lokasi"];
        $random_status = $statuses[array_rand($statuses)];

        echo "<h2 style='font-weight: 800; color: #ccd6f6;'>DETAIL PAKET</h2>";
        echo "<hr style='border-color: #233554;'>";
        
        echo "<div class='text-left mt-4'>";
            echo "<p class='info-label'>Nomor Resi</p>";
            echo "<p class='info-value' style='color: #FF6600; font-size: 1.4rem;'>$no_resi</p>";
            
            echo "<p class='info-label'>Pengirim</p>";
            echo "<p class='info-value'>" . htmlspecialchars($data['nama_pengirim']) . "</p>";
            
            echo "<p class='info-label'>Tujuan</p>";
            echo "<p class='info-value'>" . htmlspecialchars($data['alamat_tujuan']) . "</p>";
        echo "</div>";

        echo "<div class='status-badge'>$random_status</div>";

    } else {
        echo "<h2 style='color: #ff4d4d;'>MAAF</h2>";
        echo "<p style='color: #8892b0;'>Nomor resi <b>$no_resi</b> tidak ditemukan dalam sistem kami.</p>";
    }

    echo "<a href='index.php#lacak' class='btn-back'>← Kembali Lacak Lagi</a>";
    echo "</div>";
}

echo "</body></html>";
?>
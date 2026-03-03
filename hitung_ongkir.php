<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $asal = $_POST['asal'];
    $tujuan = $_POST['tujuan'];
    $berat = intval($_POST['berat']);
    $layanan = $_POST['layanan'];

    // Random Pricing Logic
    if ($layanan == "domestik") {
        $biaya = ($berat <= 10) ? rand(15000, 50000) : rand(50000, 200000);
    } else {
        $biaya = ($berat <= 10) ? rand(50000, 100000) : rand(100000, 500000);
    }

    $formatted = "Rp " . number_format($biaya, 0, ',', '.');

    echo "<div style='background:#0A192F; color:white; height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; font-family:sans-serif;'>
            <div style='border:1px solid #FF6600; padding:40px; border-radius:15px; text-align:center;'>
                <h2>ESTIMASI BIAYA</h2>
                <h1 style='color:#4FFFB0;'>$formatted</h1>
                <p>$asal ke $tujuan ($berat kg)</p>
                <a href='index.php' style='color:#FF6600;'>Kembali</a>
            </div>
          </div>";
}
?>
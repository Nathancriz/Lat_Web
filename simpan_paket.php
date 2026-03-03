<?php
// Enable error reporting for PHP 8.0
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if connection exists
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get data safely
    $jenis  = $_POST['jenis_delivery'] ?? 'Kargo';
    $nama   = $_POST['nama_pengirim'] ?? '';
    $alamat = $_POST['alamat_tujuan'] ?? '';
    $berat  = $_POST['berat'] ?? 0;
    
    // Generate Receipt
    $no_resi = "EXP-" . strtoupper(substr(md5(time()), 0, 8));

    // Prepare SQL
    $sql = "INSERT INTO pengiriman (no_resi, jenis_delivery, nama_pengirim, alamat_tujuan, berat) 
            VALUES ('$no_resi', '$jenis', '$nama', '$alamat', '$berat')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Berhasil! No Resi Anda: $no_resi');
                window.location.href='index.php';
              </script>";
    } else {
        // This will tell us if the table 'pengiriman' is missing
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
    echo "Form not submitted correctly.";
}
?>
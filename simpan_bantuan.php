<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email_user']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan_user']);

    $query = "INSERT INTO pesan_bantuan (email, pesan) VALUES ('$email', '$pesan')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Pesan berhasil dikirim ke Customer Service!');
                window.location.href='index.php#bantuan';
              </script>";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
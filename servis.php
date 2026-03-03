<?php
include 'koneksi.php';

// ambil data servis
$query = mysqli_query($conn, "SELECT * FROM servis");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Servis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">Daftar Jenis Delivery</h2>

    <table class="table table-bordered table-striped">
        <thead class="bg-dark text-white text-center">
            <tr>
                <th>No</th>
                <th>Nama Servis</th>
                <th>Deskripsi</th>
                <th>Estimasi</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            $no = 1;
            while($data = mysqli_fetch_assoc($query)):
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= $data['nama_servis']; ?></td>
                <td><?= $data['deskripsi']; ?></td>
                <td><?= $data['estimasi']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
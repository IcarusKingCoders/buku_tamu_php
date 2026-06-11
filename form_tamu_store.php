<?php

// Koneksi ke database
include_once 'functions/mysql_1.php';

// Mengambil data dari form QR
$nama_tamu = $_POST['nama_tamu'];
$instansi_asal = $_POST['instansi_asal'];
$no_hp = $_POST['no_hp'];
$tujuan_kunjungan = $_POST['tujuan_kunjungan'];

// Mengambil tanggal saat ini
$tanggal_kunjungan = date('Y-m-d');

// Mengambil jam saat ini
$jam_kunjungan = date('H:i:s');

// Query menyimpan data tamu ke database
$sql = "INSERT INTO tamu
(
    nama_tamu,
    instansi_asal,
    no_hp,
    tujuan_kunjungan,
    tanggal_kunjungan,
    jam_kunjungan
)
VALUES
(
    '$nama_tamu',
    '$instansi_asal',
    '$no_hp',
    '$tujuan_kunjungan',
    '$tanggal_kunjungan',
    '$jam_kunjungan'
)";

// Menjalankan query
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>Berhasil</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="alert alert-success text-center">

            <h4>

                Data Berhasil Disimpan

            </h4>

            <p>

                Terima kasih telah mengisi buku tamu digital.

            </p>

        </div>

    </div>

</div>

</div>

</body>

</html>

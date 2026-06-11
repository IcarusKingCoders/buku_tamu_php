<?php

// Menjalankan session
session_start();

// Mengecek apakah user sudah login
if(!isset($_SESSION['user'])){

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>QR Code Buku Tamu</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

    <div class="col-md-6">

        <!-- Card QR Code -->
        <div class="card shadow-lg border-0">

            <div class="card-header bg-primary text-white text-center">

                <h4 class="mb-0">

                    QR Code Buku Tamu

                </h4>

            </div>

            <div class="card-body text-center">

                <!-- Menampilkan QR Code -->
                <img
                    src="assets/qrcode.png"
                    alt="QR Code Buku Tamu"
                    class="img-fluid mb-3"
                    width="250">

                <hr>

                <!-- Penjelasan QR -->
                <p>

                    Scan QR Code menggunakan smartphone
                    untuk mengisi buku tamu digital.

                </p>

                <div class="alert alert-info">

                    Tamu tidak perlu login.
                    Setelah scan QR, tamu dapat langsung
                    mengisi form kunjungan.

                </div>

                <!-- Tombol kembali -->
                <a
                    href="index.php"
                    class="btn btn-primary">

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

</div>

</body>

</html>

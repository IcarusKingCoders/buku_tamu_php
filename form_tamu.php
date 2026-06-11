<?php

// Mengatur zona waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>Form Buku Tamu</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h4>Form Buku Tamu Digital</h4>

            </div>

            <div class="card-body">

                <!-- Form dikirim ke form_tamu_store.php -->
                <form action="form_tamu_store.php" method="POST">

                    <div class="mb-3">

                        <!-- Input nama tamu -->
                        <label>Nama Tamu</label>

                        <input
                            type="text"
                            name="nama_tamu"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <!-- Input instansi asal -->
                        <label>Instansi Asal</label>

                        <input
                            type="text"
                            name="instansi_asal"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <!-- Input nomor HP -->
                        <label>No HP</label>

                        <input
                            type="text"
                            name="no_hp"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <!-- Input tujuan kunjungan -->
                        <label>Tujuan Kunjungan</label>

                        <textarea
                            name="tujuan_kunjungan"
                            class="form-control"
                            rows="3"
                            required></textarea>

                    </div>

                    <!-- Tombol simpan -->
                    <button
                        type="submit"
                        class="btn btn-success w-100">

                        Simpan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</div>

</body>

</html>

<!-- tamu_create.php digunakan oleh admin yang sudah login. -->
<!-- form_tamu.php digunakan oleh tamu umum melalui QR Code tanpa login. -->
<!-- Keduanya menyimpan data ke tabel tamu yang sama. -->
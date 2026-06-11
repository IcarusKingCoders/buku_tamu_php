<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengambil id tamu dari URL
$id = $_GET['id'];

// Mengambil data tamu berdasarkan id
$query = mysqli_query(
    $conn,
    "SELECT * FROM tamu WHERE id_tamu='$id'"
);

// Mengubah hasil query menjadi array
$data = mysqli_fetch_assoc($query);

?>

<h3>Hapus Data Tamu</h3>

<hr>

<div class="alert alert-danger">


Apakah anda yakin ingin menghapus data tamu:

<br><br>

<b><?= $data['nama_tamu']; ?></b>


</div>

<a
 href="index.php?tab=tamu_destroy&id=<?= $data['id_tamu']; ?>"
 class="btn btn-danger">


Ya, Hapus


</a>

<a
 href="index.php?tab=tamu"
 class="btn btn-secondary">


Batal


</a>

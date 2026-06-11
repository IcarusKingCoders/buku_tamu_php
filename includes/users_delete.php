<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengambil id user dari URL
$id = $_GET['id'];

// Mengambil data user berdasarkan id
$query = mysqli_query(
    $conn,
    "SELECT * FROM user WHERE id_user='$id'"
);

// Mengubah hasil query menjadi array
$data = mysqli_fetch_assoc($query);

?>

<h3>Hapus User</h3>

<hr>

<div class="alert alert-danger">

Apakah anda yakin ingin menghapus user:

<br><br>

<b><?= $data['username']; ?></b>

</div>

<a
 href="index.php?tab=users_destroy&id=<?= $data['id_user']; ?>"
 class="btn btn-danger">

Ya, Hapus

</a>

<a
 href="index.php?tab=user"
 class="btn btn-secondary">

Batal

</a>

<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengambil id tamu dari URL
$id = $_GET['id'];

// Mengambil data tamu berdasarkan id
$query = mysqli_query(
    $conn,
    "SELECT * FROM tamu WHERE id_tamu = '$id'"
);

// Mengubah hasil query menjadi array
$data = mysqli_fetch_assoc($query);

?>

<h3>Edit Data Tamu</h3>

<hr>

<form action="index.php?tab=tamu_update" method="POST">

<!-- Menyimpan id tamu -->
<input
    type="hidden"
    name="id_tamu"
    value="<?= $data['id_tamu']; ?>">

<div class="mb-3">

    <!-- Nama tamu -->
    <label class="form-label">
        Nama Tamu
    </label>

    <input
        type="text"
        name="nama_tamu"
        class="form-control"
        value="<?= $data['nama_tamu']; ?>"
        required>

</div>

<div class="mb-3">

    <!-- Instansi asal -->
    <label class="form-label">
        Instansi Asal
    </label>

    <input
        type="text"
        name="instansi_asal"
        class="form-control"
        value="<?= $data['instansi_asal']; ?>"
        required>

</div>

<div class="mb-3">

    <!-- Nomor HP -->
    <label class="form-label">
        No HP
    </label>

    <input
        type="text"
        name="no_hp"
        class="form-control"
        value="<?= $data['no_hp']; ?>"
        required>

</div>

<div class="mb-3">

    <!-- Tujuan kunjungan -->
    <label class="form-label">
        Tujuan Kunjungan
    </label>

    <textarea
        name="tujuan_kunjungan"
        class="form-control"
        rows="3"
        required><?= $data['tujuan_kunjungan']; ?></textarea>

</div>

<div class="mb-3">

    <!-- Tanggal kunjungan -->
    <label class="form-label">
        Tanggal Kunjungan
    </label>

    <input
        type="date"
        name="tanggal_kunjungan"
        class="form-control"
        value="<?= $data['tanggal_kunjungan']; ?>"
        required>

</div>

<div class="mb-3">

    <!-- Jam kunjungan -->
    <label class="form-label">
        Jam Kunjungan
    </label>

    <input
        type="time"
        name="jam_kunjungan"
        class="form-control"
        value="<?= $data['jam_kunjungan']; ?>"
        required>

</div>

<!-- Tombol update -->
<button
    type="submit"
    class="btn btn-warning">

    Update

</button>

<!-- Tombol kembali -->
<a
    href="index.php?tab=tamu"
    class="btn btn-secondary">

    Kembali

</a>


</form>

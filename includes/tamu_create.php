<?php

// Mengecek apakah user sudah login
if (!isset($_SESSION['user'])) {

    header("Location: login.php");
    exit();

}

?>

<h3>Tambah Data Tamu</h3>

<hr>

<form action="index.php?tab=tamu_store" method="POST">


<div class="mb-3">

    <!-- Input nama tamu -->
    <label class="form-label">
        Nama Tamu
    </label>

    <input
        type="text"
        name="nama_tamu"
        class="form-control"
        required>

</div>

<div class="mb-3">

    <!-- Input instansi asal -->
    <label class="form-label">
        Instansi Asal
    </label>

    <input
        type="text"
        name="instansi_asal"
        class="form-control"
        required>

</div>

<div class="mb-3">

    <!-- Input nomor HP -->
    <label class="form-label">
        No HP
    </label>

    <input
        type="text"
        name="no_hp"
        class="form-control"
        required>

</div>

<div class="mb-3">

    <!-- Input tujuan kunjungan -->
    <label class="form-label">
        Tujuan Kunjungan
    </label>

    <textarea
        name="tujuan_kunjungan"
        class="form-control"
        rows="3"
        required></textarea>

</div>

<div class="mb-3">

    <!-- Input tanggal kunjungan -->
    <label class="form-label">
        Tanggal Kunjungan
    </label>

    <input
        type="date"
        name="tanggal_kunjungan"
        class="form-control"
        required>

</div>

<div class="mb-3">

    <!-- Input jam kunjungan -->
    <label class="form-label">
        Jam Kunjungan
    </label>

    <input
        type="time"
        name="jam_kunjungan"
        class="form-control"
        required>

</div>

<!-- Tombol simpan -->
<button
    type="submit"
    class="btn btn-success">

    Simpan

</button>

<!-- Tombol kembali -->
<a
    href="index.php?tab=tamu"
    class="btn btn-secondary">

    Kembali

</a>


</form>

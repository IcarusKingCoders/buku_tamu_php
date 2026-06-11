<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengecek apakah form dikirim menggunakan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data dari form
    $nama_tamu = $_POST['nama_tamu'];
    $instansi_asal = $_POST['instansi_asal'];
    $no_hp = $_POST['no_hp'];
    $tujuan_kunjungan = $_POST['tujuan_kunjungan'];
    $tanggal_kunjungan = $_POST['tanggal_kunjungan'];
    $jam_kunjungan = $_POST['jam_kunjungan'];

    // Query untuk menyimpan data tamu
    $sql = "INSERT INTO tamu (
                nama_tamu,
                instansi_asal,
                no_hp,
                tujuan_kunjungan,
                tanggal_kunjungan,
                jam_kunjungan
            )
            VALUES (
                '$nama_tamu',
                '$instansi_asal',
                '$no_hp',
                '$tujuan_kunjungan',
                '$tanggal_kunjungan',
                '$jam_kunjungan'
            )";

    // Menjalankan query
    $result = mysqli_query($conn, $sql);

    // Jika data berhasil disimpan
    if ($result) {

        header("Location: index.php?tab=tamu");
        exit();

    } else {

        echo "Data gagal disimpan";
        echo "<br>";
        echo mysqli_error($conn);

    }

}

?>

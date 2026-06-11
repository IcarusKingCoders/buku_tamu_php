<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengecek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data dari form edit
    $id_tamu = $_POST['id_tamu'];
    $nama_tamu = $_POST['nama_tamu'];
    $instansi_asal = $_POST['instansi_asal'];
    $no_hp = $_POST['no_hp'];
    $tujuan_kunjungan = $_POST['tujuan_kunjungan'];
    $tanggal_kunjungan = $_POST['tanggal_kunjungan'];
    $jam_kunjungan = $_POST['jam_kunjungan'];

    // Query update data tamu
    $sql = "UPDATE tamu SET

                nama_tamu = '$nama_tamu',
                instansi_asal = '$instansi_asal',
                no_hp = '$no_hp',
                tujuan_kunjungan = '$tujuan_kunjungan',
                tanggal_kunjungan = '$tanggal_kunjungan',
                jam_kunjungan = '$jam_kunjungan'

            WHERE id_tamu = '$id_tamu'";

    // Menjalankan query
    $result = mysqli_query($conn, $sql);

    // Jika berhasil update
    if ($result) {

        header("Location: index.php?tab=tamu");
        exit();

    } else {

        echo "Data gagal diupdate";
        echo "<br>";
        echo mysqli_error($conn);

    }

}

?>

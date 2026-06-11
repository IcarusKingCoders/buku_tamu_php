<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengambil seluruh data tamu
$query = mysqli_query(
    $conn,
    "SELECT * FROM tamu ORDER BY id_tamu DESC"
);

?>

<!-- Judul Halaman -->

<div class="d-flex justify-content-between align-items-center mb-3">

<h3>Data Tamu</h3>

<?php if($_SESSION['role'] == 'admin'){ ?>

<!-- Tombol tambah tamu hanya untuk admin -->
<a
    href="index.php?tab=tamu_create"
    class="btn btn-primary">

    Tambah Tamu

</a>

<?php } ?>

</div>

<!-- Card untuk membungkus tabel -->

<div class="card shadow-sm">

<div class="card-body">

    <table class="table table-hover table-bordered align-middle">

        <thead class="table-primary">

            <tr>

                <th width="5%">No</th>
                <th>Nama Tamu</th>
                <th>Instansi Asal</th>
                <th>No HP</th>
                <th>Tujuan Kunjungan</th>
                <th>Tanggal</th>
                <th>Jam</th>

                <?php if($_SESSION['role'] == 'admin'){ ?>

                <th width="15%">Aksi</th>

                <?php } ?>

            </tr>

        </thead>

        <tbody>

        <?php

        // Nomor urut tabel
        $no = 1;

        // Menampilkan seluruh data tamu
        while($row = mysqli_fetch_assoc($query)) {

        ?>

        <tr>

            <!-- Nomor urut -->
            <td><?= $no++; ?></td>

            <!-- Menampilkan data tamu -->
            <td><?= $row['nama_tamu']; ?></td>
            <td><?= $row['instansi_asal']; ?></td>
            <td><?= $row['no_hp']; ?></td>
            <td><?= $row['tujuan_kunjungan']; ?></td>
            <td><?= $row['tanggal_kunjungan']; ?></td>
            <td><?= $row['jam_kunjungan']; ?></td>

            <?php if($_SESSION['role'] == 'admin'){ ?>

            <td>

                <!-- Tombol edit data -->
                <a
                    href="index.php?tab=tamu_edit&id=<?= $row['id_tamu']; ?>"
                    class="btn btn-outline-warning btn-sm">

                    Edit

                </a>

                <!-- Tombol hapus data -->
                <a
                    href="index.php?tab=tamu_delete&id=<?= $row['id_tamu']; ?>"
                    class="btn btn-outline-danger btn-sm">

                    Hapus

                </a>

            </td>

            <?php } ?>

        </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</div>

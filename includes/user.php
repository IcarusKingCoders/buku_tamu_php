<?php

// Koneksi database
include_once __DIR__ . '/../functions/mysql_1.php';

// Mengambil seluruh data user
$query = mysqli_query(
    $conn,
    "SELECT * FROM user ORDER BY id_user DESC"
);

?>

<!-- Judul Halaman -->

<div class="d-flex justify-content-between align-items-center mb-3">
    
<h3>Data User</h3>

<!-- Tombol tambah user -->
<a
    href="index.php?tab=users_create"
    class="btn btn-primary">

    Tambah User

</a>

</div>

<!-- Card pembungkus tabel -->

<div class="card shadow-sm">

<div class="card-body">

    <table class="table table-hover table-bordered align-middle">

        <thead class="table-primary">

            <tr>

                <th width="10%">No</th>
                <th>Username</th>
                <th>Role</th>
                <th width="20%">Aksi</th>

            </tr>

        </thead>

        <tbody>

            <?php

            // Nomor urut tabel
            $no = 1;

            // Menampilkan seluruh data user
            while($row = mysqli_fetch_assoc($query)) {

            ?>

            <tr>

                <!-- Nomor urut -->
                <td><?= $no++; ?></td>

                <!-- Data User -->
                <td><?= $row['username']; ?></td>

                <!-- Menampilkan role user -->
                <td>

                    <?php

                    // Menampilkan badge berdasarkan role
                    if($row['role'] == 'admin'){

                        echo '<span class="badge bg-danger">Admin</span>';

                    }else{

                        echo '<span class="badge bg-success">User</span>';

                    }

                    ?>

                </td>

                <td>

                    <!-- Tombol Edit -->
                    <a
                        href="index.php?tab=users_edit&id=<?= $row['id_user']; ?>"
                        class="btn btn-outline-warning btn-sm">

                        Edit

                    </a>

                    <!-- Tombol Hapus -->
                    <a
                        href="index.php?tab=users_delete&id=<?= $row['id_user']; ?>"
                        class="btn btn-outline-danger btn-sm">

                        Hapus

                    </a>

                </td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

</div>

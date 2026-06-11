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

<h3>Edit User</h3>

<hr>

<form action="index.php?tab=users_update" method="POST">

<!-- Menyimpan id user -->
<input
    type="hidden"
    name="id_user"
    value="<?= $data['id_user']; ?>">

<div class="mb-3">

    <!-- Username -->
    <label class="form-label">
        Username
    </label>

    <input
        type="text"
        name="username"
        class="form-control"
        value="<?= $data['username']; ?>"
        required>

</div>

<div class="mb-3">

    <!-- Password baru -->
    <label class="form-label">
        Password Baru
    </label>

    <input
        type="password"
        name="password"
        class="form-control">

    <small>
        Kosongkan jika tidak ingin mengubah password
    </small>

</div>

<div class="mb-3">

    <!-- Role -->
    <label class="form-label">
        Role
    </label>

    <select
        name="role"
        class="form-control"
        required>

        <option value="admin"
            <?= ($data['role'] == 'admin') ? 'selected' : ''; ?>>
            Admin
        </option>

        <option value="user"
            <?= ($data['role'] == 'user') ? 'selected' : ''; ?>>
            User
        </option>

    </select>

</div>

<button
    type="submit"
    class="btn btn-warning">

    Update

</button>

<a
    href="index.php?tab=user"
    class="btn btn-secondary">

    Kembali

</a>

</form>

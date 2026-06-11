<?php

// Mengecek apakah user sudah login
if (!isset($_SESSION['user'])) {

    header("Location: login.php");
    exit();

}

?>

<h3>Tambah User</h3>

<hr>

<form action="index.php?tab=users_store" method="POST">

<div class="mb-3">

    <!-- Input username -->
    <label class="form-label">
        Username
    </label>

    <input
        type="text"
        name="username"
        class="form-control"
        required>

</div>

<div class="mb-3">

    <!-- Input password -->
    <label class="form-label">
        Password
    </label>

    <input
        type="password"
        name="password"
        class="form-control"
        required>

</div>

<div class="mb-3">

    <!-- Pilihan role -->
    <label class="form-label">
        Role
    </label>

    <select
        name="role"
        class="form-control"
        required>

        <option value="">-- Pilih Role --</option>
        <option value="admin">Admin</option>
        <option value="user">User</option>

    </select>

</div>

<!-- Tombol simpan -->
<button
    type="submit"
    class="btn btn-success">

    Simpan

</button>

<!-- Tombol kembali -->
<a
    href="index.php?tab=user"
    class="btn btn-secondary">

    Kembali

</a>

</form>

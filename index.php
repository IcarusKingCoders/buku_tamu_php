<?php

// Menjalankan session
session_start();

// Mengecek apakah user sudah login
if (!isset($_SESSION['user'])) {

    header("Location: login.php");
    exit();

}

// Halaman default
$tab = $_GET['tab'] ?? 'tamu';

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>Buku Tamu Digital Instansi</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-4">

<!-- Header -->
<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h2 class="mb-1">
                    Buku Tamu Digital Instansi
                </h2>

                <small class="text-muted">
                    Sistem Pencatatan Kunjungan Tamu
                </small>

            </div>

            <span class="badge bg-primary fs-6">

                <?= strtoupper($_SESSION['role']); ?>

            </span>

        </div>

    </div>

</div>

<!-- Informasi Login -->
<div class="alert alert-info">

    Login sebagai :

    <b><?= $_SESSION['user']; ?></b>

</div>

<!-- Menu -->
<ul class="nav nav-tabs mb-4">

    <li class="nav-item">

        <a
            class="nav-link <?= ($tab == 'tamu') ? 'active' : ''; ?>"
            href="index.php?tab=tamu">

            Data Tamu

        </a>

    </li>

    <?php if($_SESSION['role'] == 'admin'){ ?>

    <li class="nav-item">

        <a
            class="nav-link <?= ($tab == 'user') ? 'active' : ''; ?>"
            href="index.php?tab=user">

            Data User

        </a>

    </li>

    <?php } ?>

    <li class="nav-item">

        <a
            class="nav-link"
            href="qr.php">

            QR Code

        </a>

    </li>

    <li class="nav-item ms-auto">

        <a
            class="nav-link text-danger"
            href="logout.php">

            Logout

        </a>

    </li>

</ul>

<?php

switch($tab){

    // Data Tamu
    case 'tamu':
        include "includes/tamu.php";
        break;

    // CRUD Tamu
    case 'tamu_create':
        include "includes/tamu_create.php";
        break;

    case 'tamu_store':
        include "includes/tamu_store.php";
        break;

    case 'tamu_edit':
        include "includes/tamu_edit.php";
        break;

    case 'tamu_update':
        include "includes/tamu_update.php";
        break;

    case 'tamu_delete':
        include "includes/tamu_delete.php";
        break;

    case 'tamu_destroy':
        include "includes/tamu_destroy.php";
        break;

    // Data User
    case 'user':
        include "includes/user.php";
        break;

    // CRUD User
    case 'users_create':
        include "includes/users_create.php";
        break;

    case 'users_store':
        include "includes/users_store.php";
        break;

    case 'users_edit':
        include "includes/users_edit.php";
        break;

    case 'users_update':
        include "includes/users_update.php";
        break;

    case 'users_delete':
        include "includes/users_delete.php";
        break;

    case 'users_destroy':
        include "includes/users_destroy.php";
        break;

    // Default
    default:
        include "includes/tamu.php";
        break;

}

?>

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

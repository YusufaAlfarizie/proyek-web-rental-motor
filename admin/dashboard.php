<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// hitung data
$motor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM motor"));
$pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan"));
$transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            overflow-x: hidden;
        }
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .card {
            border-radius: 15px;
        }
        .card:hover {
            transform: scale(1.05);
            transition: 0.3s;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-3">
            <h4>Rental Motor</h4>
            <hr>

            <a href="dashboard.php">Dashboard</a>
            <a href="motor.php">Data Motor</a>
            <a href="pelanggan.php">Data Pelanggan</a>
            <a href="transaksi.php">Transaksi</a>
            <a href="laporan.php">Laporan</a>

            <hr>
            <a href="../auth/logout.php">Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-4">

            <!-- NAVBAR -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Dashboard</h3>
                <span>Halo, <?= $_SESSION['username']; ?> 👋</span>
            </div>

            <!-- CARD -->
            <div class="row">

                <!-- MOTOR -->
                <div class="col-md-4">
                    <div class="card bg-primary text-white p-3 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <h5>Total Motor</h5>
                            <h2><?= $motor['total']; ?></h2>
                        </div>
                        <i class="bi bi-bicycle" style="font-size: 40px;"></i>
                    </div>
                </div>

                <!-- PELANGGAN -->
                <div class="col-md-4">
                    <div class="card bg-success text-white p-3 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <h5>Total Pelanggan</h5>
                            <h2><?= $pelanggan['total']; ?></h2>
                        </div>
                        <i class="bi bi-people-fill" style="font-size: 40px;"></i>
                    </div>
                </div>

                <!-- TRANSAKSI -->
                <div class="col-md-4">
                    <div class="card bg-warning text-white p-3 d-flex flex-row align-items-center justify-content-between">
                        <div>
                            <h5>Total Transaksi</h5>
                            <h2><?= $transaksi['total']; ?></h2>
                        </div>
                        <i class="bi bi-receipt-cutoff" style="font-size: 40px;"></i>
                    </div>
                </div>

            </div>

            <!-- INFO TAMBAHAN -->
            <div class="mt-5">
                <h5>Selamat datang di sistem Rental Motor 🚀</h5>
                <p>Gunakan menu di samping untuk mengelola data.</p>
            </div>

        </div>

    </div>
</div>

</body>
</html>
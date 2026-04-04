<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Rental Motor</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { overflow-x: hidden; }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background: #343a40;
            color: white;
            padding: 20px;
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

    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="motor.php"><i class="bi bi-bicycle"></i> Data Motor</a>
    <a href="pelanggan.php"><i class="bi bi-people"></i> Pelanggan</a>
    <a href="transaksi.php"><i class="bi bi-receipt"></i> Transaksi</a>
    <a href="laporan.php"><i class="bi bi-file-earmark-text"></i> Laporan</a>

    <hr>
    <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

<!-- NAVBAR -->
<div class="d-flex justify-content-between mb-4">
    <h3>Dashboard</h3>
    <span>Halo, <?= $_SESSION['username']; ?> 👋</span>
</div>
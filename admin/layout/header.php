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
        body {
            margin: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #343a40;
            color: white;
            padding: 20px;
        }

        .sidebar h4 {
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #495057;
        }

        /* CONTENT */
        .content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background: #f8f9fa;
        }

        /* CARD */
        .card {
            border-radius: 15px;
        }

        .card:hover {
            transform: translateY(-5px);
            transition: 0.3s;
        }

        /* GAMBAR */
        .card img {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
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
<div class="content">

<!-- NAVBAR -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Dashboard</h3>
    <span>Halo, <?= $_SESSION['username']; ?> 👋</span>
</div>
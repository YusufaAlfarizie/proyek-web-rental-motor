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
    <title>Dashboard Admin</title>
</head>
<body>
    <h1>Dashboard Rental Motor</h1>
    <p>Selamat datang, <?php echo $_SESSION['username']; ?>!</p>

    <hr>

    <ul>
        <li><a href="motor.php">Data Motor</a></li>
        <li><a href="pelanggan.php">Data Pelanggan</a></li>
        <li><a href="transaksi.php">Transaksi Rental</a></li>
        <li><a href="laporan.php">Laporan</a></li>
        <li><a href="../auth/logout.php">Logout</a></li>
    </ul>

    <hr>

    <h3>Statistik</h3>
    <p>Total Motor: (nanti ambil dari database)</p>
    <p>Total Transaksi: (nanti ambil dari database)</p>
</body>
</html>
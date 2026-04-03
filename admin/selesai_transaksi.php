<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Ambil id_motor dari transaksi
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_motor FROM transaksi WHERE id_transaksi=$id"));
$id_motor = $data['id_motor'];

// Update transaksi
mysqli_query($conn, "UPDATE transaksi SET status='selesai' WHERE id_transaksi=$id");

// Update motor jadi tersedia lagi
mysqli_query($conn, "UPDATE motor SET status='tersedia' WHERE id_motor=$id_motor");

header("Location: transaksi.php");
?>
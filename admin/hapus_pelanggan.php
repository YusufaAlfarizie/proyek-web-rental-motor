<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$cek = mysqli_query($conn,
    "SELECT * FROM transaksi WHERE id_pelanggan=$id");

if(mysqli_num_rows($cek) > 0){
    echo "
    <script>
        alert('Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi!');
        window.location='pelanggan.php';
    </script>
    ";
    exit;
}

mysqli_query($conn,
    "DELETE FROM pelanggan WHERE id_pelanggan=$id");

header("Location: pelanggan.php");
?>
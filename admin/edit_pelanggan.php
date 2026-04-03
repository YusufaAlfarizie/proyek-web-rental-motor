<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan=$id");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE pelanggan SET
        nama='$_POST[nama]',
        alamat='$_POST[alamat]',
        no_hp='$_POST[no_hp]',
        no_ktp='$_POST[no_ktp]'
        WHERE id_pelanggan=$id");

    header("Location: pelanggan.php");
}
?>

<h2>Edit Pelanggan</h2>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $d['nama']; ?>"><br><br>
    Alamat: <textarea name="alamat"><?= $d['alamat']; ?></textarea><br><br>
    No HP: <input type="text" name="no_hp" value="<?= $d['no_hp']; ?>"><br><br>
    No KTP: <input type="text" name="no_ktp" value="<?= $d['no_ktp']; ?>"><br><br>

    <button name="update">Update</button>
</form>
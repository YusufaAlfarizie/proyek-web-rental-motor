<?php
include '../config/koneksi.php';

if (isset($_POST['submit'])) {
    mysqli_query($conn, "INSERT INTO pelanggan 
    (nama, alamat, no_hp, no_ktp) 
    VALUES 
    ('$_POST[nama]', '$_POST[alamat]', '$_POST[no_hp]', '$_POST[no_ktp]')");

    header("Location: pelanggan.php");
}
?>

<h2>Tambah Pelanggan</h2>

<form method="POST">
    Nama: <input type="text" name="nama"><br><br>
    Alamat: <textarea name="alamat"></textarea><br><br>
    No HP: <input type="text" name="no_hp"><br><br>
    No KTP: <input type="text" name="no_ktp"><br><br>

    <button name="submit">Simpan</button>
</form>
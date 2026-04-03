<?php
include '../config/koneksi.php';

if (isset($_POST['submit'])) {
    mysqli_query($conn, "INSERT INTO motor 
    (nama_motor, merk, tahun, plat_nomor, harga_sewa) 
    VALUES 
    ('$_POST[nama_motor]', '$_POST[merk]', '$_POST[tahun]', '$_POST[plat]', '$_POST[harga]')");

    header("Location: motor.php");
}
?>

<h2>Tambah Motor</h2>

<form method="POST">
    Nama Motor: <input type="text" name="nama_motor"><br><br>
    Merk: <input type="text" name="merk"><br><br>
    Tahun: <input type="number" name="tahun"><br><br>
    Plat: <input type="text" name="plat"><br><br>
    Harga: <input type="number" name="harga"><br><br>

    <button name="submit">Simpan</button>
</form>
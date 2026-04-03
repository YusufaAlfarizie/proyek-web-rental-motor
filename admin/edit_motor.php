<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM motor WHERE id_motor=$id");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE motor SET
        nama_motor='$_POST[nama_motor]',
        merk='$_POST[merk]',
        tahun='$_POST[tahun]',
        plat_nomor='$_POST[plat]',
        harga_sewa='$_POST[harga]',
        status='$_POST[status]'
        WHERE id_motor=$id");

    header("Location: motor.php");
}
?>

<h2>Edit Motor</h2>

<form method="POST">
    Nama Motor: <input type="text" name="nama_motor" value="<?= $d['nama_motor']; ?>"><br><br>
    Merk: <input type="text" name="merk" value="<?= $d['merk']; ?>"><br><br>
    Tahun: <input type="number" name="tahun" value="<?= $d['tahun']; ?>"><br><br>
    Plat: <input type="text" name="plat" value="<?= $d['plat_nomor']; ?>"><br><br>
    Harga: <input type="number" name="harga" value="<?= $d['harga_sewa']; ?>"><br><br>

    Status:
    <select name="status">
        <option value="tersedia">Tersedia</option>
        <option value="disewa">Disewa</option>
    </select><br><br>

    <button name="update">Update</button>
</form>
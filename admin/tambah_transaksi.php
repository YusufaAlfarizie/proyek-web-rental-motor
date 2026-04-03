<?php
include '../config/koneksi.php';

$motor = mysqli_query($conn, "SELECT * FROM motor WHERE status='tersedia'");
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");

if (isset($_POST['submit'])) {

    $id_motor = $_POST['motor'];
    $id_pelanggan = $_POST['pelanggan'];
    $tgl_sewa = $_POST['tgl_sewa'];
    $tgl_kembali = $_POST['tgl_kembali'];

    // Ambil harga motor
    $m = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga_sewa FROM motor WHERE id_motor=$id_motor"));
    $harga = $m['harga_sewa'];

    // Hitung lama hari
    $start = strtotime($tgl_sewa);
    $end = strtotime($tgl_kembali);
    $lama = ($end - $start) / (60*60*24);

    $total = $lama * $harga;

    // Simpan transaksi
    mysqli_query($conn, "INSERT INTO transaksi 
    (id_motor, id_pelanggan, tanggal_sewa, tanggal_kembali, total_harga)
    VALUES 
    ('$id_motor','$id_pelanggan','$tgl_sewa','$tgl_kembali','$total')");

    // Update status motor
    mysqli_query($conn, "UPDATE motor SET status='disewa' WHERE id_motor=$id_motor");

    header("Location: transaksi.php");
}
?>

<h2>Tambah Transaksi</h2>

<form method="POST">
    Motor:
    <select name="motor">
        <?php while($m=mysqli_fetch_assoc($motor)){ ?>
        <option value="<?= $m['id_motor']; ?>"><?= $m['nama_motor']; ?></option>
        <?php } ?>
    </select><br><br>

    Pelanggan:
    <select name="pelanggan">
        <?php while($p=mysqli_fetch_assoc($pelanggan)){ ?>
        <option value="<?= $p['id_pelanggan']; ?>"><?= $p['nama']; ?></option>
        <?php } ?>
    </select><br><br>

    Tanggal Sewa:
    <input type="date" name="tgl_sewa"><br><br>

    Tanggal Kembali:
    <input type="date" name="tgl_kembali"><br><br>

    <button name="submit">Simpan</button>
</form>
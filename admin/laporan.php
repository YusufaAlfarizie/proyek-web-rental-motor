<?php
include '../config/koneksi.php';

$where = "";

if (isset($_POST['filter'])) {
    $dari = $_POST['dari'];
    $ke = $_POST['ke'];

    $where = "WHERE tanggal_sewa BETWEEN '$dari' AND '$ke'";
}

$query = mysqli_query($conn, "
SELECT t.*, m.nama_motor, p.nama 
FROM transaksi t
JOIN motor m ON t.id_motor = m.id_motor
JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
$where
");
?>

<h2>Laporan Transaksi Rental Motor</h2>

<form method="POST">
    Dari Tanggal: <input type="date" name="dari">
    Sampai Tanggal: <input type="date" name="ke">
    <button name="filter">Filter</button>
</form>

<br>

<button onclick="window.print()">🖨️ Cetak</button>

<br><br>
<?php
$total = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT SUM(total_harga) as total FROM transaksi
"));
?>

<h3>Total Pendapatan: Rp <?= $total['total']; ?></h3>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Motor</th>
    <th>Pelanggan</th>
    <th>Tgl Sewa</th>
    <th>Tgl Kembali</th>
    <th>Total</th>
    <th>Status</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($query)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_motor']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['tanggal_sewa']; ?></td>
    <td><?= $row['tanggal_kembali']; ?></td>
    <td><?= $row['total_harga']; ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php } ?>

</table>
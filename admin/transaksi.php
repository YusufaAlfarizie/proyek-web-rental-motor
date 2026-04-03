<?php
session_start();
include '../config/koneksi.php';

$data = mysqli_query($conn, "
SELECT t.*, m.nama_motor, p.nama 
FROM transaksi t
JOIN motor m ON t.id_motor = m.id_motor
JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
");
?>

<h2>Data Transaksi</h2>
<a href="tambah_transaksi.php">+ Tambah Transaksi</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Motor</th>
    <th>Pelanggan</th>
    <th>Tgl Sewa</th>
    <th>Tgl Kembali</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_motor']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['tanggal_sewa']; ?></td>
    <td><?= $row['tanggal_kembali']; ?></td>
    <td><?= $row['total_harga']; ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <?php if ($row['status'] == 'dipinjam') { ?>
            <a href="selesai_transaksi.php?id=<?= $row['id_transaksi']; ?>">Selesai</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>
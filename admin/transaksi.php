<?php
include 'layout/header.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "
SELECT t.*, m.nama_motor, p.nama 
FROM transaksi t
JOIN motor m ON t.id_motor = m.id_motor
JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
");
?>

<h3>Data Transaksi</h3>

<a href="tambah_transaksi.php" class="btn btn-primary mb-3">
    <i class="bi bi-plus"></i> Tambah Transaksi
</a>

<table class="table table-bordered table-striped table-hover">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Motor</th>
    <th>Pelanggan</th>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_motor']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['tanggal_sewa']; ?> - <?= $row['tanggal_kembali']; ?></td>
    <td>Rp <?= number_format($row['total_harga']); ?></td>
    <td>
        <?php if($row['status']=='dipinjam'){ ?>
            <span class="badge bg-warning">Dipinjam</span>
        <?php } else { ?>
            <span class="badge bg-success">Selesai</span>
        <?php } ?>
    </td>
    <td>
        <?php if($row['status']=='dipinjam'){ ?>
            <a href="selesai_transaksi.php?id=<?= $row['id_transaksi']; ?>" class="btn btn-success btn-sm">
                <i class="bi bi-check"></i>
            </a>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>

<?php include 'layout/footer.php'; ?>
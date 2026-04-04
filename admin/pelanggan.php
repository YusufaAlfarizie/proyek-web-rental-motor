<?php
include 'layout/header.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM pelanggan");
?>

<h3>Data Pelanggan</h3>

<a href="tambah_pelanggan.php" class="btn btn-primary mb-3">
    <i class="bi bi-plus"></i> Tambah Pelanggan
</a>

<table class="table table-bordered table-striped table-hover">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>No HP</th>
    <th>No KTP</th>
    <th>Aksi</th>
</tr>
</thead>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['alamat']; ?></td>
    <td><?= $row['no_hp']; ?></td>
    <td><?= $row['no_ktp']; ?></td>
    <td>
        <a href="edit_pelanggan.php?id=<?= $row['id_pelanggan']; ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i>
        </a>
        <a href="hapus_pelanggan.php?id=<?= $row['id_pelanggan']; ?>" class="btn btn-danger btn-sm">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php } ?>

</table>

<?php include 'layout/footer.php'; ?>
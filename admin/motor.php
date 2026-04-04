<?php
include 'layout/header.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM motor");
?>

<h3>Data Motor</h3>
<a href="tambah_motor.php" class="btn btn-primary mb-3">+ Tambah Motor</a>

<table class="table table-bordered table-striped">
<tr>
    <th>No</th>
    <th>Gambar</th>
    <th>Nama</th>
    <th>Merk</th>
    <th>Tahun</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><img src="../assets/img/<?= $row['gambar']; ?>" width="80"></td>
    <td><?= $row['nama_motor']; ?></td>
    <td><?= $row['merk']; ?></td>
    <td><?= $row['tahun']; ?></td>
    <td><?= $row['harga_sewa']; ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <a href="edit_motor.php?id=<?= $row['id_motor']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus_motor.php?id=<?= $row['id_motor']; ?>" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<?php include 'layout/footer.php'; ?>
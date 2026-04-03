<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM motor");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Motor</title>
</head>
<body>

<h2>Data Motor</h2>
<a href="tambah_motor.php">+ Tambah Motor</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Motor</th>
        <th>Merk</th>
        <th>Tahun</th>
        <th>Plat</th>
        <th>Harga</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama_motor']; ?></td>
        <td><?= $row['merk']; ?></td>
        <td><?= $row['tahun']; ?></td>
        <td><?= $row['plat_nomor']; ?></td>
        <td><?= $row['harga_sewa']; ?></td>
        <td><?= $row['status']; ?></td>
        <td>
            <a href="edit_motor.php?id=<?= $row['id_motor']; ?>">Edit</a> |
            <a href="hapus_motor.php?id=<?= $row['id_motor']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
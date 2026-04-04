<?php
include 'layout/header.php';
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

// total pendapatan
$total = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT SUM(total_harga) as total FROM transaksi
"));
?>

<h3>Laporan Transaksi</h3>

<form method="POST" class="row g-3 mb-3">
    <div class="col-md-3">
        <input type="date" name="dari" class="form-control">
    </div>
    <div class="col-md-3">
        <input type="date" name="ke" class="form-control">
    </div>
    <div class="col-md-3">
        <button name="filter" class="btn btn-primary">
            <i class="bi bi-search"></i> Filter
        </button>
        <button onclick="window.print()" type="button" class="btn btn-success">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
</form>

<h5>Total Pendapatan: <span class="text-success">Rp <?= number_format($total['total']); ?></span></h5>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Motor</th>
    <th>Pelanggan</th>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Status</th>
</tr>
</thead>

<?php $no=1; while($row=mysqli_fetch_assoc($query)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_motor']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['tanggal_sewa']; ?> - <?= $row['tanggal_kembali']; ?></td>
    <td>Rp <?= number_format($row['total_harga']); ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php } ?>

</table>

<?php include 'layout/footer.php'; ?>
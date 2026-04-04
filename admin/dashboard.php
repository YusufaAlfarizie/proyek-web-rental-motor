<?php
include 'layout/header.php';
include '../config/koneksi.php';

$motor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM motor"));
$pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan"));
$transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"));
?>

<div class="row">

    <div class="col-md-4">
        <div class="card bg-primary text-white p-3 d-flex justify-content-between flex-row">
            <div>
                <h5>Total Motor</h5>
                <h2><?= $motor['total']; ?></h2>
            </div>
            <i class="bi bi-bicycle" style="font-size:40px;"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white p-3 d-flex justify-content-between flex-row">
            <div>
                <h5>Total Pelanggan</h5>
                <h2><?= $pelanggan['total']; ?></h2>
            </div>
            <i class="bi bi-people-fill" style="font-size:40px;"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-white p-3 d-flex justify-content-between flex-row">
            <div>
                <h5>Total Transaksi</h5>
                <h2><?= $transaksi['total']; ?></h2>
            </div>
            <i class="bi bi-receipt-cutoff" style="font-size:40px;"></i>
        </div>
    </div>

</div>

<?php include 'layout/footer.php'; ?>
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

<hr>

<h4 class="mt-4 mb-3">Katalog Motor</h4>

<div class="row">

    <?php
    $data_motor = mysqli_query($conn, "SELECT * FROM motor ORDER BY id_motor DESC LIMIT 6");
    while($m = mysqli_fetch_assoc($data_motor)) {
    ?>

    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">

            <!-- GAMBAR -->
            <img src="../assets/img/<?= $m['gambar']; ?>" 
                class="card-img-top" 
                style="height:180px; object-fit:cover;">

            <div class="card-body">

                <!-- NAMA -->
                <h6><?= $m['nama_motor']; ?></h6>
                <small class="text-muted"><?= $m['merk']; ?></small>

                <!-- HARGA -->
                <p class="text-primary mb-1">
                    Rp <?= number_format($m['harga_sewa']); ?>/hari
                </p>

                <!-- STATUS -->
                <?php if($m['status'] == 'tersedia'){ ?>
                    <span class="badge bg-success">Tersedia</span>
                <?php } else { ?>
                    <span class="badge bg-danger">Disewa</span>
                <?php } ?>

            </div>

        </div>
    </div>

    <?php } ?>

</div>

<a href="motor.php" class="btn btn-outline-primary btn-sm mt-2">
    Lihat Semua
</a>

<?php include 'layout/footer.php'; ?>
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card bg-primary text-white p-3 d-flex justify-content-between flex-row">
            <div>
                <h5>Total Motor</h5>
                <h2><?= $motor; ?></h2>
            </div>
            <i class="bi bi-bicycle" style="font-size:40px; opacity: 0.8;"></i>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card bg-success text-white p-3 d-flex justify-content-between flex-row">
            <div>
                <h5>Total Pelanggan</h5>
                <h2><?= $pelanggan; ?></h2>
            </div>
            <i class="bi bi-people-fill" style="font-size:40px; opacity: 0.8;"></i>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card bg-warning text-white p-3 d-flex justify-content-between flex-row">
            <div>
                <h5>Total Transaksi</h5>
                <h2><?= $transaksi; ?></h2>
            </div>
            <i class="bi bi-receipt-cutoff" style="font-size:40px; opacity: 0.8;"></i>
        </div>
    </div>
</div>

<hr>

<h4 class="mt-4 mb-3"><i class="bi bi-images"></i> Katalog Motor Terbaru</h4>

<div class="row">
    <?php foreach($katalog as $m) : ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img src="<?= base_url('assets/img/' . $m['gambar']); ?>" class="card-img-top" style="height:200px; object-fit:cover;" alt="<?= $m['nama_motor'] ?>">
            <div class="card-body">
                <h5 class="card-title"><?= $m['nama_motor']; ?></h5>
                <h6 class="card-subtitle mb-2 text-muted"><?= $m['merk']; ?> - <?= $m['tahun']; ?></h6>
                <p class="text-primary fw-bold mb-2">Rp <?= number_format($m['harga_sewa'], 0, ',', '.'); ?> / hari</p>
                <?php if($m['status'] == 'tersedia') : ?>
                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Tersedia</span>
                <?php else : ?>
                    <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Disewa</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="text-center mt-3">
    <a href="<?= base_url('admin/motor') ?>" class="btn btn-outline-primary"><i class="bi bi-arrow-right-circle"></i> Lihat Semua Motor</a>
</div>

<?= $this->endSection() ?>

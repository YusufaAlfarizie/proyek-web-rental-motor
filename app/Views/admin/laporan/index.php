<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-file-earmark-text"></i> Laporan Transaksi</h4>
        <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Cetak Laporan</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Motor</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                $total_pendapatan = 0;
                foreach($transaksi as $t) : 
                    if($t['status'] == 'selesai') {
                        $total_pendapatan += $t['total_harga'];
                    }
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $t['nama_pelanggan']; ?></td>
                    <td><?= $t['nama_motor']; ?></td>
                    <td><?= date('d-m-Y', strtotime($t['tanggal_sewa'])); ?></td>
                    <td><?= date('d-m-Y', strtotime($t['tanggal_kembali'])); ?></td>
                    <td>Rp <?= number_format($t['total_harga'], 0, ',', '.'); ?></td>
                    <td>
                        <?php if($t['status'] == 'selesai') : ?>
                            <span class="badge bg-success">Selesai</span>
                        <?php else : ?>
                            <span class="badge bg-warning text-dark">Berjalan</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="5" class="text-end fw-bold">Total Pendapatan (Selesai)</td>
                    <td colspan="2" class="fw-bold text-success">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<style>
@media print {
    .sidebar, .btn, .alert { display: none !important; }
    .content { margin-left: 0 !important; padding: 0 !important; }
    .card { border: none !important; box-shadow: none !important; }
}
</style>

<?= $this->endSection() ?>

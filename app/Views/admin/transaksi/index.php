<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-receipt"></i> Data Transaksi</h4>
        <a href="<?= base_url('admin/tambah_transaksi') ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Transaksi</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Motor</th>
                    <th>Pelanggan</th>
                    <th>Tgl Sewa</th>
                    <th>Tgl Kembali</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($transaksi as $t) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= $t['nama_motor']; ?></strong></td>
                    <td><?= $t['nama_pelanggan']; ?></td>
                    <td><?= date('d-m-Y', strtotime($t['tanggal_sewa'])); ?></td>
                    <td><?= date('d-m-Y', strtotime($t['tanggal_kembali'])); ?></td>
                    <td class="text-primary fw-bold">Rp <?= number_format($t['total_harga'], 0, ',', '.'); ?></td>
                    <td>
                        <?php if($t['status'] == 'selesai') : ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Selesai</span>
                        <?php else : ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Berjalan</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($t['status'] != 'selesai') : ?>
                            <a href="<?= base_url('admin/selesai_transaksi/'.$t['id_transaksi']) ?>" class="btn btn-success btn-sm" onclick="return confirm('Tandai transaksi ini sebagai selesai?')"><i class="bi bi-check2-all"></i> Selesaikan</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

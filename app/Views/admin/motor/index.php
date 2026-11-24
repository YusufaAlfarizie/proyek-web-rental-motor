<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-bicycle"></i> Data Motor</h4>
        <a href="<?= base_url('admin/tambah_motor') ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Motor</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Motor</th>
                    <th>Merk</th>
                    <th>Tahun</th>
                    <th>Plat Nomor</th>
                    <th>Harga Sewa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($motor as $m) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <img src="<?= base_url('assets/img/' . $m['gambar']) ?>" alt="Motor" width="80" class="img-thumbnail rounded">
                    </td>
                    <td><strong><?= $m['nama_motor']; ?></strong></td>
                    <td><?= $m['merk']; ?></td>
                    <td><?= $m['tahun']; ?></td>
                    <td><span class="badge bg-secondary"><?= $m['plat_nomor']; ?></span></td>
                    <td>Rp <?= number_format($m['harga_sewa'], 0, ',', '.'); ?></td>
                    <td>
                        <?php if($m['status'] == 'tersedia') : ?>
                            <span class="badge bg-success">Tersedia</span>
                        <?php else : ?>
                            <span class="badge bg-danger">Disewa</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/edit_motor/'.$m['id_motor']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                        <a href="<?= base_url('admin/hapus_motor/'.$m['id_motor']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

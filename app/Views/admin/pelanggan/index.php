<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bi bi-people"></i> Data Pelanggan</h4>
        <a href="<?= base_url('admin/tambah_pelanggan') ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Pelanggan</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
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
            <tbody>
                <?php $no=1; foreach($pelanggan as $p) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= $p['nama']; ?></strong></td>
                    <td><?= $p['alamat']; ?></td>
                    <td><?= $p['no_hp']; ?></td>
                    <td><?= $p['no_ktp']; ?></td>
                    <td>
                        <a href="<?= base_url('admin/edit_pelanggan/'.$p['id_pelanggan']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                        <a href="<?= base_url('admin/hapus_pelanggan/'.$p['id_pelanggan']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

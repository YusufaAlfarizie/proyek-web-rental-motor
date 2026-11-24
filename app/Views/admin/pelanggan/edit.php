<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4" style="max-width: 600px; margin: 0 auto;">
    <h4 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Pelanggan</h4>

    <form action="<?= base_url('admin/update_pelanggan/'.$pelanggan['id_pelanggan']) ?>" method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= $pelanggan['nama'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" required><?= $pelanggan['alamat'] ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= $pelanggan['no_hp'] ?>" required>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label">No KTP</label>
                <input type="text" name="no_ktp" class="form-control" value="<?= $pelanggan['no_ktp'] ?>" required>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('admin/pelanggan') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Data</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

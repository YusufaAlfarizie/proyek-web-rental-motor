<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4" style="max-width: 600px; margin: 0 auto;">
    <h4 class="mb-4"><i class="bi bi-plus-circle"></i> Tambah Motor</h4>

    <form action="<?= base_url('admin/simpan_motor') ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Motor</label>
            <input type="text" name="nama_motor" class="form-control" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Merk</label>
                <input type="text" name="merk" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga Sewa / Hari</label>
                <input type="number" name="harga" class="form-control" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Gambar Motor</label>
            <input type="file" name="gambar" class="form-control" accept="image/*" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('admin/motor') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Data</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

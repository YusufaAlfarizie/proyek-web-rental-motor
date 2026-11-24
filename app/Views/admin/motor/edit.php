<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4" style="max-width: 600px; margin: 0 auto;">
    <h4 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Motor</h4>

    <form action="<?= base_url('admin/update_motor/'.$motor['id_motor']) ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Motor</label>
            <input type="text" name="nama_motor" class="form-control" value="<?= $motor['nama_motor'] ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Merk</label>
                <input type="text" name="merk" class="form-control" value="<?= $motor['merk'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="<?= $motor['tahun'] ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat" class="form-control" value="<?= $motor['plat_nomor'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga Sewa / Hari</label>
                <input type="number" name="harga" class="form-control" value="<?= $motor['harga_sewa'] ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="tersedia" <?= ($motor['status'] == 'tersedia') ? 'selected' : '' ?>>Tersedia</option>
                <option value="disewa" <?= ($motor['status'] == 'disewa') ? 'selected' : '' ?>>Disewa</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Ganti Gambar (Kosongkan jika tidak diganti)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <div class="mt-2">
                <img src="<?= base_url('assets/img/'.$motor['gambar']) ?>" width="100" class="img-thumbnail">
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('admin/motor') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Data</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

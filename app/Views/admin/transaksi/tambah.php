<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card p-4" style="max-width: 600px; margin: 0 auto;">
    <h4 class="mb-4"><i class="bi bi-plus-circle"></i> Tambah Transaksi</h4>

    <form action="<?= base_url('admin/simpan_transaksi') ?>" method="POST">
        
        <div class="mb-3">
            <label class="form-label">Pilih Motor</label>
            <select name="motor" class="form-select" required>
                <option value="">-- Pilih Motor --</option>
                <?php foreach($motor as $m) : ?>
                    <option value="<?= $m['id_motor'] ?>"><?= $m['nama_motor'] ?> - Rp <?= number_format($m['harga_sewa'], 0, ',', '.') ?>/hari</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Pilih Pelanggan</label>
            <select name="pelanggan" class="form-select" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php foreach($pelanggan as $p) : ?>
                    <option value="<?= $p['id_pelanggan'] ?>"><?= $p['nama'] ?> (<?= $p['no_hp'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Sewa</label>
                <input type="date" name="tgl_sewa" class="form-control" required>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" name="tgl_kembali" class="form-control" required>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('admin/transaksi') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Buat Transaksi</button>
        </div>

    </form>
</div>

<?= $this->endSection() ?>

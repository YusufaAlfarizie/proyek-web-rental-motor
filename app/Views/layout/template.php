<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Rental Motor' ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            overflow-x: hidden;
            background: #f8f9fa;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #343a40;
            color: white;
            padding: 20px;
            z-index: 1000;
        }

        .sidebar h4 {
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #495057;
            padding-left: 15px;
        }

        /* CONTENT */
        .content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
        }

        /* CARD */
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<?php if(session()->get('login')) : ?>
<div class="sidebar">
    <h4><i class="bi bi-bicycle"></i> Rental Motor</h4>
    <hr>
    <a href="<?= base_url('admin') ?>" class="<?= (current_url(true)->getSegment(2) == '') ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="<?= base_url('admin/motor') ?>" class="<?= (current_url(true)->getSegment(2) == 'motor') ? 'active' : '' ?>"><i class="bi bi-bicycle"></i> Data Motor</a>
    <a href="<?= base_url('admin/pelanggan') ?>" class="<?= (current_url(true)->getSegment(2) == 'pelanggan') ? 'active' : '' ?>"><i class="bi bi-people"></i> Pelanggan</a>
    <a href="<?= base_url('admin/transaksi') ?>" class="<?= (current_url(true)->getSegment(2) == 'transaksi') ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Transaksi</a>
    <a href="<?= base_url('admin/laporan') ?>" class="<?= (current_url(true)->getSegment(2) == 'laporan') ? 'active' : '' ?>"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    <hr>
    <a href="<?= base_url('auth/logout') ?>" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>
<?php endif; ?>

<!-- CONTENT -->
<div class="content" <?= !session()->get('login') ? 'style="margin-left:0;"' : '' ?>>
    
    <div class="main-content">
        <?php if(session()->get('login')) : ?>
        <!-- NAVBAR -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><?= $title ?? 'Dashboard' ?></h3>
            <span>Halo, <strong><?= session()->get('username'); ?></strong> 👋</span>
        </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('pesan'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- DYNAMIC CONTENT -->
        <?= $this->renderSection('content') ?>

    </div>

    <!-- FOOTER -->
    <footer class="text-center mt-5">
        <hr>
        <p class="text-muted mb-1">
            &copy; <?= date("Y"); ?> Rental Motor - CI4 & Bootstrap 5
        </p>
        <small class="text-secondary">
            Developed by <b>Yusufarizie.</b>
        </small>
    </footer>

</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.css"></script>
</body>
</html>

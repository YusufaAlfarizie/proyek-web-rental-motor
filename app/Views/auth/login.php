<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #2c2c54, #40407a);
            height: 100vh;
        }

        .login-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .login-card input, .login-card button {
            border-radius: 10px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card p-4 login-card" style="width: 350px;">
    
    <div class="text-center mb-3">
        <i class="bi bi-person-circle" style="font-size: 50px; color: #40407a;"></i>
        <h4 class="mt-2" style="color: #2c2c54; font-weight: bold;">Login Admin</h4>
    </div>

    <?php if(session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger p-2 text-center" role="alert">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('auth/proses') ?>">

        <div class="mb-3">
            <label class="form-label text-muted">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-muted">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2" style="background: #40407a; border: none;">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </button>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.css"></script>
</body>
</html>

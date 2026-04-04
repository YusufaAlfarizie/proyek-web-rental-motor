<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
        }

        .login-card {
            border-radius: 15px;
        }

        .login-card input {
            border-radius: 10px;
        }

        .login-card button {
            border-radius: 10px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card p-4 shadow login-card" style="width: 350px;">
    
    <div class="text-center mb-3">
        <i class="bi bi-person-circle" style="font-size: 50px;"></i>
        <h4 class="mt-2">Login Admin</h4>
    </div>

    <form method="POST" action="proses_login.php">

        <div class="mb-3">
            <label>Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </button>

    </form>

</div>

</body>
</html>
<?php
session_start();
include 'config/koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['id_user']  = $user['id_user'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password tidak sesuai!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem | SIM-INFRA Kelompok 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1d4ed8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Pola titik halus menyatu dengan tema dashboard */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 22px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.35);
        }

        .form-control {
            border-radius: 12px;
            padding: 0.7rem 1rem;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .input-group-text {
            border-radius: 12px 0 0 12px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-right: none;
            color: #64748b;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        .btn-login {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        }

        .demo-box {
            background-color: #f1f5f9;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 0.85rem;
        }
    </style>
</head>
<body class="p-3">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                <div class="login-card p-4 p-md-5">
                    
                    <div class="text-center mb-4">
                        <div class="brand-logo mb-3">
                            <i class="bi bi-buildings-fill text-white fs-3"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">SIM-INFRA</h4>
                        <p class="text-muted small mb-0">Sistem Informasi Infrastruktur • Kelompok 2</p>
                    </div>

                    <?php if ($error != "") : ?>
                        <div class="alert alert-danger d-flex align-items-center py-2 px-3 rounded-3 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div><?= $error; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" id="inputUser" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" id="inputPass" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary btn-login w-100 text-white mb-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                        </button>
                    </form>

                    <!-- Shortcut Akun Demo (Klik untuk isi otomatis saat presentasi) -->
                    <div class="demo-box">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-dark"><i class="bi bi-key-fill text-primary me-1"></i>Akses Cepat Demo:</span>
                            <span class="badge bg-white text-muted border" style="font-size: 0.65rem;">Klik untuk isi</span>
                        </div>
<div class="d-flex gap-2">
    <button type="button" class="btn btn-sm btn-outline-primary bg-white w-50 rounded-3 fw-semibold" onclick="isiDemo('damar', '123456')">
        <i class="bi bi-shield-lock me-1"></i>Admin (Damar)
    </button>
    <button type="button" class="btn btn-sm btn-outline-secondary bg-white w-50 rounded-3 fw-semibold" onclick="isiDemo('fauzan', '123456')">
        <i class="bi bi-wrench me-1"></i>Teknisi (Fauzan)
    </button>
</div>
                    </div>

                </div>
                <p class="text-center text-white-50 small mt-3 mb-0">&copy; 2026 Kelompok 2 • Teknik Informatika FTII</p>
            </div>
        </div>
    </div>

    <script>
        function isiDemo(user, pass) {
            document.getElementById('inputUser').value = user;
            document.getElementById('inputPass').value = pass;
        }
    </script>

</body>
</html>
<?php
include 'koneksi.php';

if (isLoggedIn()) {
    redirect($_SESSION['role'] === 'admin' ? 'dashboard_admin.php' : 'dashboard_user.php');
}

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm) {
        $error = 'Password dan konfirmasi tidak sama!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $check = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($check) > 0) {
            $error = 'Email sudah terdaftar, gunakan email lain!';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';

            $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashedPassword, $role);

            if (mysqli_stmt_execute($stmt)) {
                $success = 'Akun berhasil dibuat! Silakan login.';
                echo "<script>alert('$success'); window.location='login.php';</script>";
                exit;
            } else {
                $error = 'Terjadi kesalahan saat menyimpan akun!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - Delta Force</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
    }
    .card {
      background-color: rgba(255, 255, 255, 0.1);
      border: none;
      border-radius: 20px;
      backdrop-filter: blur(15px);
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
      padding: 30px;
      width: 100%;
      max-width: 400px;
      animation: fadeIn 0.8s ease-in-out;
    }
    .register-logo {
      width: 120px;
      height: auto;
      display: block;
      margin: 0 auto 15px;
      filter: drop-shadow(0 0 10px rgba(0, 123, 255, 0.5));
    }
    .form-control {
      border-radius: 10px;
      background-color: rgba(255,255,255,0.2);
      color: white;
      border: none;
    }
    .form-control::placeholder {
      color: #ddd;
    }
    .btn-success {
      border-radius: 10px;
      background-color: #28a745;
      border: none;
    }
    .btn-success:hover {
      background-color: #218838;
    }
    a {
      color: #00bfff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="card text-center">
    <img src="assets/logo.png" alt="Logo Delta Force" class="register-logo">
    <h3 class="mb-3">Create Your Account</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger py-2 mb-3"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="mb-3">
        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
      </div>
      <button type="submit" name="register" class="btn btn-success w-100 mb-3">Create Account</button>
    </form>

    <p class="mt-2">Sudah punya akun? <a href="login.php">Login di sini</a></p>
  </div>
</body>
</html>

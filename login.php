<?php
session_start();
require_once 'config/config.php';

// Sudah login sebagai admin → langsung dashboard
if (
    isset($_SESSION['user_id']) &&
    isset($_SESSION['role']) &&
    $_SESSION['role'] === 'admin'
) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify((string)$password, (string)$hashed_password)) {
            // sesi user
            $_SESSION['user_id']  = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role']     = $role;

            // Redirect berdasarkan role
            if ($role === 'admin') {

                header("Location: dashboard.php");
            } else {

                header("Location: landing.php");
            }

            exit;
            // Cek apakah user ini admin
            if ($role !== 'admin') {
                $error = "Akun ini tidak memiliki akses admin.";
            } else {
                $_SESSION['user_id']  = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role']     = $role;
                header("Location: dashboard.php");
                exit;
            }
        } else {
            $error = "Password yang Anda masukkan salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - THT Health</title>
    <link rel="stylesheet" href="assets/style/style.css">
    <link rel="stylesheet" href="assets/style/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <!-- kembali ke beranda -->
    <!-- <a href="landing.php" class="back-home">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a> -->

    <div class="bubbles">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <div class="auth-card">
        <h2>Login</h2>
        <p class="subtitle">Silakan login</p>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['akses']) && $_GET['akses'] === 'ditolak'): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-ban"></i> Akses ditolak. Hanya admin yang boleh masuk.
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group password-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" required autocomplete="username">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="form-group password-group">

                <label>Password</label>

                <div class="input-wrapper">

                    <i class="fa-solid fa-lock lock-icon"></i>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Password"
                        required
                        autocomplete="current-password">

                    <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>

                </div>

            </div>
            <button type="submit" class="btn-auth">
                <!-- <i class="fa-solid fa-right-to-bracket"></i> -->
                Masuk
            </button>
        </form>

        <p class="auth-link">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
    <!-- icon mata -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function() {

            if (password.type === 'password') {
                password.type = 'text';
                togglePassword.classList.remove('fa-eye');
                togglePassword.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                togglePassword.classList.remove('fa-eye-slash');
                togglePassword.classList.add('fa-eye');
            }

        });
    </script>
</body>

</html>
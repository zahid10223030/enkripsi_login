<?php
session_start();
include 'db.php';
include 'rc4.php';

// Jika sudah login, langsung ke index
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Enkripsi Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4 fw-bold text-primary">Form Login</h3>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username:</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-primary rounded-pill">Login</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <p>Belum punya akun? <a href="register.php" class="text-decoration-none fw-semibold">Daftar di sini</a></p>
                    </div>

                    <?php
                    if (isset($_POST['login'])) {
                        $username = $_POST['username'];
                        $password = $_POST['password'];

                        $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
                        $user = mysqli_fetch_assoc($query);

                        if ($user) {
                            $metode = $user['metode'];

                            if ($metode == 'md5') {
                                $hashed = md5($password);
                            } elseif ($metode == 'sha256') {
                                $hashed = hash('sha256', $password);
                            } else {
                                $hashed = rc4('kunciRahasia', $password);
                            }

                            if ($hashed === $user['password']) {
                                $_SESSION['username'] = $user['username'];
                                $_SESSION['password_encrypted'] = $user['password'];
                                $_SESSION['metode'] = strtoupper($user['metode']);
                                header("Location: index.php");
                                exit;
                            } else {
                                echo "<div class='alert alert-danger mt-3'>Password salah.</div>";
                            }
                        } else {
                            echo "<div class='alert alert-warning mt-3'>Username tidak ditemukan.</div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

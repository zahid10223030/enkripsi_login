<?php
session_start();
include 'db.php';
include 'rc4.php';

// Jika sudah login, langsung arahkan ke index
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
    <title>Register - Enkripsi Login</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4 fw-bold text-primary">Form Pendaftaran</h3>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username:</label>
                            <input type="text" class="form-control" name="username" id="username" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" class="form-control" name="password" id="password" required>
                        </div>

                        <div class="mb-4">
                            <label for="metode" class="form-label">Metode Enkripsi:</label>
                            <select name="metode" id="metode" class="form-select">
                                <option value="md5">MD5</option>
                                <option value="sha256">SHA-256</option>
                                <option value="rc4">RC4</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="register" class="btn btn-primary rounded-pill">Daftar</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <?php
                        if (isset($_POST['register'])) {
                            $username = $_POST['username'];
                            $password = $_POST['password'];
                            $metode = $_POST['metode'];

                            // Cek apakah username sudah ada
                            $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
                            if (mysqli_num_rows($check) > 0) {
                                echo "<div class='alert alert-danger mt-3'>Username sudah terdaftar!</div>";
                            } else {
                                if ($metode == 'md5') {
                                    $hashed = md5($password);
                                } elseif ($metode == 'sha256') {
                                    $hashed = hash('sha256', $password);
                                } else {
                                    $hashed = rc4('kunciRahasia', $password);
                                }

                                $sql = "INSERT INTO users (username, password, metode) VALUES ('$username', '$hashed', '$metode')";
                                if (mysqli_query($conn, $sql)) {
                                    echo "<div class='alert alert-success mt-3'>Pendaftaran berhasil! 
                                            <a href='login.php' class='text-decoration-none fw-semibold'>Login sekarang</a>
                                          </div>";
                                } else {
                                    echo "<div class='alert alert-danger mt-3'>Error: " . mysqli_error($conn) . "</div>";
                                }
                            }
                        } else {
                            echo "<p class='mt-3'>Sudah punya akun? 
                                    <a href='login.php' class='text-decoration-none fw-semibold'>Login di sini</a>
                                  </p>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

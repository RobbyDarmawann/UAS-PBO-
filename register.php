<?php
include 'koneksi.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    // 1. Ambil data dari form
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    $conf_pass = $_POST['confirm_password'];

    // 2. Validasi Password
    if ($pass !== $conf_pass) {
        $error = "Konfirmasi password tidak sesuai!";
    } else {
        // 3. Cek apakah NIP atau Email sudah terdaftar
        $check = mysqli_query($conn, "SELECT * FROM dosen WHERE nip='$nip' OR email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "NIP atau Email sudah terdaftar! Silakan login.";
        } else {
            // 4. Enkripsi Password (Hashing) agar aman
            $password_hashed = password_hash($pass, PASSWORD_DEFAULT);

            // 5. Simpan ke Database
            $query = "INSERT INTO dosen (nip, nama_lengkap, email, password) VALUES ('$nip', '$nama', '$email', '$password_hashed')";
            
            if (mysqli_query($conn, $query)) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan sistem: " . mysqli_error($conn);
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
    <title>Daftar Akun - SIMPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        .register-section {
            /* Background sama dengan login */
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/bg-rektorat.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 0; /* Padding agar tidak kepotong di layar kecil */
        }

        .register-card {
            background: rgba(30, 30, 30, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 600px; /* Lebih lebar sedikit dari login */
            color: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.9);
            border: none;
            padding: 10px;
            margin-bottom: 15px;
        }
        
        .btn-daftar {
            background-color: #5cb85c;
            color: white;
            font-weight: 600;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-daftar:hover {
            background-color: #4cae4c;
        }

        .login-link {
            color: #FFA500;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link:hover {
            color: #ff8c00;
        }
    </style>
</head>
<body>

    <section class="register-section">
        <div class="register-card">
            <div class="text-center mb-4">
                <img src="assets/logo-simpad.png" alt="Logo" width="50" class="mb-2">
                <h3>Pendaftaran Dosen</h3>
                <p class="text-white-50 small">Lengkapi data diri untuk membuat akun SIMPAD</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success py-2 small">
                    <?php echo $success; ?> <a href="login.php" class="fw-bold">Klik disini untuk Login</a>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label small">NIP</label>
                        <input type="number" name="nip" class="form-control" placeholder="Nomor Induk Pegawai" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap & Gelar" required>
                    </div>
                </div>

                <label class="form-label small">Email Universitas</label>
                <input type="email" name="email" class="form-control" placeholder="contoh@ung.ac.id" required>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label small">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Buat Password" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Konfirmasi Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi Password" required>
                    </div>
                </div>

                <button type="submit" name="register" class="btn-daftar mt-3">DAFTAR SEKARANG</button>
            </form>

            <div class="text-center mt-4 small">
                Sudah memiliki akun? <a href="login.php" class="login-link">Login disini</a>
            </div>
        </div>
    </section>

</body>
</html>
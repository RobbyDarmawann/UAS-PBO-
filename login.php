<?php
session_start();
include 'koneksi.php';

$error = "";

// Proses saat tombol Login ditekan
if (isset($_POST['login'])) {
    $role = $_POST['role']; // Menangkap role (dosen atau admin)
    $password_input = $_POST['password'];

    if ($role == 'admin') {
        // --- LOGIKA LOGIN ADMIN ---
        $username = mysqli_real_escape_string($conn, $_POST['identifier']);
        
        $query = "SELECT * FROM admin WHERE username='$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            // Cek Password (untuk admin dummy kita pakai plain text dulu sesuai insert sebelumnya)
            // Jika nanti pakai hash, ganti jadi: if(password_verify($password_input, $row['password']))
            if ($password_input == $row['password']) {
                $_SESSION['login'] = true;
                $_SESSION['role'] = 'admin';
                $_SESSION['user_id'] = $row['id_admin'];
                $_SESSION['nama'] = $row['nama_lengkap'];
                
                // Redirect ke Dashboard Admin (Nanti kita buat)
                header("Location: admin_dashboard.php"); 
                exit;
            }
        }
        $error = "Username atau Password Admin salah!";

    } else {
        // --- LOGIKA LOGIN DOSEN ---
        $nip = mysqli_real_escape_string($conn, $_POST['identifier']);

        $query = "SELECT * FROM dosen WHERE nip='$nip'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            // Verifikasi Password
            if (password_verify($password_input, $row['password'])) {
                $_SESSION['login'] = true;
                $_SESSION['role'] = 'dosen';
                $_SESSION['user_id'] = $row['id_dosen'];
                $_SESSION['nama'] = $row['nama_lengkap'];
                $_SESSION['nip'] = $row['nip'];

                // --- PERBAIKAN DISINI (REDIRECT PINTAR) ---
                // Cek apakah ada URL tujuan yang disimpan sebelumnya?
                if (isset($_SESSION['url_tujuan'])) {
                    $url = $_SESSION['url_tujuan']; // Ambil URL-nya
                    unset($_SESSION['url_tujuan']); // Hapus agar tidak tersimpan terus
                    header("Location: " . $url);    // Pindahkan ke Detail Lowongan
                } else {
                    header("Location: dashboard.php"); // Jika login biasa, ke Dashboard
                }
                exit;
            }
        }
        $error = "NIP atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #333; 
        }

        .login-section {
            /* Background Gelap dengan gambar Rektorat */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('rektorat.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px; /* Padding kecil agar aman di HP */
        }

        /* --- KARTU LOGIN COMPACT --- */
        .login-card {
            background: rgba(20, 20, 20, 0.9); /* Lebih gelap & solid sesuai desain */
            border: 1px solid rgba(255, 255, 255, 0.15); /* Garis tepi halus */
            border-radius: 12px;
            
            /* Ukuran dibuat ramping */
            width: 100%;
            max-width: 360px; /* Lebar maksimal diperkecil (sebelumnya 400-500px) */
            
            padding: 30px 25px; /* Padding dalam disesuaikan */
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); /* Bayangan */
            text-align: center;
            margin: auto;
            position: relative;
        }

        /* --- LOGO KECIL DI ATAS --- */
        .login-logo {
            width: 300px; /* Ukuran logo dikecilkan agar proporsional */
            height: auto;
            margin-bottom: -50px;
            margin-top: -150px;
        }

        .login-title {
            font-weight: 600;
            font-size: 1.1rem; /* Ukuran font judul sedang */
            margin-bottom: 5px;
            margin-top:-100px;
            letter-spacing: 0.5px;
        }

        .login-subtitle {
            font-size: 0.75rem; /* Subtitle kecil */
            color: #bbb;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        /* --- ROLE SWITCHER (TOMBOL ADMIN/DOSEN) --- */
        .role-switch {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 30px;
            padding: 3px;
            width: 200px; /* Lebar tombol switch dibatasi */
            margin-left: auto;
            margin-right: auto;
        }
        .role-option {
            flex: 1;
            padding: 5px;
            text-align: center;
            cursor: pointer;
            border-radius: 30px;
            font-size: 0.8rem;
            color: #ccc;
            transition: 0.3s;
        }
        .role-option.active {
            background-color: white;
            color: #333;
            font-weight: 700;
        }

        /* --- FORM INPUT --- */
        .label-text {
            text-align: left;
            display: block;
            margin-bottom: 4px;
            font-size: 0.75rem;
            color: #ccc;
            margin-left: 2px;
        }

        .form-control {
            background-color: #f0f2f5;
            border: none;
            padding: 10px 15px; /* Tinggi input pas */
            font-size: 0.85rem;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .form-control:focus {
            background-color: white;
            box-shadow: 0 0 0 2px rgba(46, 204, 113, 0.5);
        }

        /* --- TOMBOL --- */
        .btn-masuk, .btn-daftar {
            width: 100%;
            border: none;
            border-radius: 6px;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 8px;
            transition: 0.2s;
        }

        .btn-masuk { background-color: #2b579a; color: white; }
        .btn-masuk:hover { background-color: #1e427a; }

        .btn-daftar { 
            background-color: #5cb85c; 
            color: white; 
            margin-top: 5px; 
            text-decoration: none; 
            display: block; 
        }
        .btn-daftar:hover { background-color: #4cae4c; color: white; }

        /* Footer Link */
        .footer-link {
            font-size: 0.75rem;
            color: #aaa;
            margin-top: 15px;
            display: block;
            text-decoration: none;
        }
        
        .bg-text-bottom { display: none; } /* Hapus teks background agar bersih */
    </style>
</head>
<body>

    <section class="login-section">
        <div class="login-card" style="z-index: 2;">
            
            <img src="Logo.png" alt="Logo" class="login-logo">
            <h2 class="login-title">Selamat Datang di SIMPAD</h2>
            <p class="login-subtitle">
                Pengelolaan penelitian dan pengabdian Dosen<br>
                Universitas Negeri Gorontalo
            </p>

            <?php if($error): ?>
                <div class="alert alert-danger py-2 mb-3" role="alert" style="font-size: 0.9rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                
                <div class="role-switch">
                    <div class="role-option active" id="tab-dosen" onclick="setRole('dosen')">Dosen</div>
                    <div class="role-option" id="tab-admin" onclick="setRole('admin')">Admin</div>
                </div>
                
                <input type="hidden" name="role" id="role-input" value="dosen">

                <div class="text-start">
                    <label class="label-text" id="label-id">NIP</label>
                    <input type="text" name="identifier" class="form-control" id="input-id" placeholder="Masukkan Nomor Induk Pegawai" required>
                </div>

                <div class="text-start">
                    <label class="label-text">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                    <div class="text-end">
                        <a href="#" class="text-white small text-decoration-none">Lupa Password?</a>
                    </div>
                </div>

                <button type="submit" name="login" class="btn-masuk">MASUK</button>
            </form>

            <div id="register-area">
                <a href="register.php" class="btn-daftar">DAFTAR</a>
            </div>
            
            <div class="mt-4">
                <a href="index.php" class="text-white text-decoration-none small">Kembali ke halaman <span class="fw-bold text-success">SIMPAD</span>.</a>
            </div>
        </div>

        <div class="bg-text-bottom">REKTORAT</div>
    </section>

    <script>
        function setRole(role) {
            // Update input hidden
            document.getElementById('role-input').value = role;

            // Update UI Tab
            if (role === 'admin') {
                document.getElementById('tab-admin').classList.add('active');
                document.getElementById('tab-dosen').classList.remove('active');
                
                // Ubah Label dan Placeholder
                document.getElementById('label-id').innerText = 'Username Admin';
                document.getElementById('input-id').placeholder = 'Masukkan Username';
                
                // Sembunyikan tombol Daftar (Admin tidak bisa daftar sendiri)
                document.getElementById('register-area').style.display = 'none';
            } else {
                document.getElementById('tab-dosen').classList.add('active');
                document.getElementById('tab-admin').classList.remove('active');
                
                // Ubah Label dan Placeholder
                document.getElementById('label-id').innerText = 'NIP';
                document.getElementById('input-id').placeholder = 'Masukkan Nomor Induk Pegawai';
                
                // Tampilkan tombol Daftar
                document.getElementById('register-area').style.display = 'block';
            }
        }
    </script>

</body>
</html>
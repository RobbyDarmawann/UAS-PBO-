<?php
session_start();
include 'koneksi.php';

// UBAH BARIS QUERY INI: Tambahkan LIMIT 8
$query = "SELECT * FROM lowongan WHERE status='Aktif' ORDER BY id_lowongan DESC LIMIT 8";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMPAD - Universitas Negeri Gorontalo</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* --- Navbar --- */
        /* --- Navbar --- */
        .navbar {
            padding: 5px 0; /* UBAH INI: Kurangi dari 15px jadi 5px atau 0px */
            height: 80px;   /* OPSIONAL: Kunci tinggi navbar agar tetap stabil */
        }
        
        .navbar-brand img {
            width: 250px;    /* UBAH INI: Atur besar logo sesuai keinginan (misal 60px - 80px) */
            height: auto;   /* Wajib auto agar gambar tidak gepeng */
            
        }

        .brand-title {
            font-size: 15px; /* Sedikit diperbesar agar imbang dengan logo */
            font-weight: bold;
            line-height: 1.1;
            color: #000;
            margin-left: -80px;
        }
        .btn-login {
            background-color: #FFA500; /* Warna Orange */
            color: white;
            font-weight: 600;
            border: none;
            padding: 8px 25px;
            border-radius: 5px;
        }
        .btn-login:hover { background-color: #e69500; color: white; }

        /* Styling Dropdown Profil */
        .profile-btn {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 8px 15px;
            border-radius: 30px;
            color: #333;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: 0.3s;
        }
        .profile-btn:hover { background-color: #e9ecef; }
        .avatar-circle {
            width: 30px; height: 30px;
            background-color: #2b579a;
            color: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
        }

        /* --- Hero Section --- */
        /* --- Update Bagian Ini --- */

        /* 1. Container Pembungkus Tombol */
        /* Kita paksa container ini punya lapisan (z-index) paling tinggi */
       .hero-section{
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('rektorat.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            min-height: 600px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
           
        }

        .hero-section .container {
            position: relative;
            z-index: 10; /* Pastikan konten ini lebih tinggi dari teks background */
        }

        /* 2. Teks Background "REKTORAT" */
        /* Kita turunkan lapisannya dan matikan event klik-nya */
        .hero-text-large {
            font-size: 4rem; 
            font-weight: 900; 
            opacity: 0.3; 
            position: absolute; 
            bottom: -30px; 
            width: 100%;
            text-align: center;
            color: #000;
            
            z-index: 1; /* Angka rendah agar berada di belakang container */
            
            /* KUNCI UTAMA: Agar klik "tembus" melewati teks ini ke tombol di bawahnya */
            pointer-events: none; 
        }
        /* --- Hero Section Logo (Logo Tengah) --- */
        .hero-logo {
            width: 500px;
            height: auto;
            
            /* UBAH INI: Gunakan nilai negatif untuk menarik elemen bawahnya naik */
            margin-bottom: -120px; 
            
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.5)); 
        }
        .hero-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: -250px; /* UBAH INI: Kurangi dari 20px jadi 5px atau 0px */
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .hero-subtitle { 
            font-size: 1.1rem; 
            margin-bottom: 40px; 
            
            /* TAMBAHKAN INI: Hapus jarak atas bawaan browser */
            margin-top: -160px;
            
            /* Jika masih kurang dekat, ubah margin-top jadi negatif, misal: -10px */
            /* margin-top: -10px; */
        }
        .hero-btn { 
            padding: 10px 25px; 
            border-radius: 5px; 
            font-weight: 500; 
            text-decoration: none; 
            color: white; 
            margin: 0 10px; 
            display: inline-flex; 
            align-items: center; 
            gap: 8px;
            
            /* TAMBAHAN BARU: Agar tombol dipaksa muncul di paling depan */
            position: relative; 
            z-index: 9999; 
            cursor: pointer;
        }
        .btn-blue { background-color: #2b579a; }
        .btn-green { background-color: #5cb85c; }
        .hero-text-large {
            font-size: 4rem; 
            font-weight: 900; 
            opacity: 0.3; 
            position: absolute; 
            bottom: -30px; 
            width: 100%;
            text-align: center;
            color: #000;
            
            z-index: 1; /* Angka rendah agar berada di belakang container */
            
            /* KUNCI UTAMA: Agar klik "tembus" melewati teks ini ke tombol di bawahnya */
            pointer-events: none; 
        }
        /* --- Lowongan Section --- */
        .lowongan-section { background-color: #000; padding: 60px 0; color: white; min-height: 400px; }
        .section-title { font-size: 2rem; font-weight: 600; margin-bottom: 10px; }
        .legend-item { display: inline-flex; align-items: center; margin-right: 15px; font-size: 0.9rem; color: #ccc; }
        .dot { height: 12px; width: 12px; border-radius: 50%; display: inline-block; margin-right: 5px; }
        .dot-green { background-color: #00ff00; }
        .dot-red { background-color: #ff0000; }
        .card-custom { background-color: white; color: black; border-radius: 10px; padding: 20px; height: 100%; text-align: center; transition: transform 0.3s; }
        .card-custom:hover { transform: translateY(-5px); }
        .year-badge { font-weight: bold; margin-bottom: 10px; display: block; }
        .card-title-custom { font-size: 0.95rem; font-weight: 600; min-height: 50px; display: flex; align-items: center; justify-content: center; }
        .date-badge { display: block; color: white; padding: 5px; border-radius: 5px; font-size: 0.8rem; margin-top: 5px; }
        .bg-start { background-color: #32CD32; }
        .bg-end { background-color: #FF4500; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="Logo.png" alt="Logo" > 
                <div class="brand-title">
                    Sistem Informasi<br>
                    Pengelolaan Penelitian dan Pengabdian<br>
                    Dosen
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    
                    <?php if (isset($_SESSION['login'])) { 
                        $dashboardLink = ($_SESSION['role'] == 'admin') ? 'admin_dashboard.php' : 'dashboard.php';
                    ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $dashboardLink; ?>">Dashboard</a></li>
                    <?php } ?>

                    <li class="nav-item"><a class="nav-link" href="#lowongan">Penelitian</a></li>
                    <li class="nav-item"><a class="nav-link" href="#lowongan">Pengabdian</a></li>
                    
                    <li class="nav-item ms-3">
                        <?php if (isset($_SESSION['login'])) { ?>
                            
                            <div class="dropdown">
                                <a href="#" class="profile-btn dropdown-toggle" role="button" data-bs-toggle="dropdown">
                                    <div class="avatar-circle">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <?php echo strtok($_SESSION['nama'], " "); ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end mt-2 shadow">
                                    <li><span class="dropdown-header">Halo, <?php echo $_SESSION['nama']; ?></span></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo $dashboardLink; ?>">
                                            <i class="bi bi-speedometer2 me-2"></i> Dashboard Saya
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="logout.php">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        <?php } else { ?>
                            
                            <a href="login.php" class="btn btn-login">Login</a>

                        <?php } ?>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container position-relative" style="z-index: 2;">
            <h1 class="hero-title">Selamat Datang di SIMPAD</h1>
            <img src="Logo.png" alt="Logo Tengah" class="hero-logo">
            <p class="hero-subtitle">
                Pengelolaan penelitian dan pengabdian Dosen<br>
                Universitas Negeri Gorontalo
            </p>
            <div class="d-flex justify-content-center gap-3">
                
                <a href="semua_lowongan.php?cari=1&kategori=Penelitian" class="hero-btn btn-blue">
                    Lowongan Penelitian <i class="bi bi-search"></i>
                </a>

                <a href="semua_lowongan.php?cari=1&kategori=Pengabdian" class="hero-btn btn-green">
                    Lowongan Pengabdian <i class="bi bi-search"></i>
                </a>
                
            </div>
        </div>
        
    </section>

    <section id="lowongan" class="lowongan-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Lowongan Penelitian dan Pengabdian</h2>
                <p class="text-secondary">Lowongan Pengabdian dan Penelitian Universitas Negeri Gorontalo</p>
                <div class="mt-3">
                    <div class="legend-item"><span class="dot dot-green"></span> Tanggal Mulai</div>
                    <div class="legend-item"><span class="dot dot-red"></span> Tanggal Berakhir</div>
                </div>
            </div>

            <div class="row g-4">
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) { 
                        $tahun = date('Y', strtotime($row['tgl_mulai']));
                        $mulai = date('d F Y', strtotime($row['tgl_mulai']));
                        $akhir = date('d F Y', strtotime($row['tgl_akhir']));
                ?>
                    <div class="col-md-3">
                        <a href="detail_lowongan.php?id=<?php echo $row['id_lowongan']; ?>" class="text-decoration-none text-dark h-100 d-block">
                            
                            <div class="card-custom overflow-hidden p-0">
                                
                                <div style="height: 150px; overflow: hidden; background-color: #e9ecef; border-bottom: 1px solid #eee;">
                                    <?php if (!empty($row['gambar'])): ?>
                                        <img src="assets/uploads/<?php echo $row['gambar']; ?>" alt="Cover" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center h-100 text-secondary">
                                            <i class="bi bi-card-image" style="font-size: 3rem; opacity: 0.5;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="year-badge mb-0"><?php echo $tahun; ?></span>
                                        
                                        <?php if($row['jenis'] == 'Penelitian'): ?>
                                            <span class="badge bg-primary" style="font-size: 0.65rem;">Penelitian</span>
                                        <?php else: ?>
                                            <span class="badge bg-success" style="font-size: 0.65rem;">Pengabdian</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-title-custom mb-3" style="min-height: 40px; align-items: flex-start; text-align: left;">
                                        <?php echo $row['judul']; ?>
                                    </div>
                                    
                                    <div class="mt-2">
                                        <div class="date-badge bg-start text-center mb-1"><?php echo $mulai; ?></div>
                                        <div class="date-badge bg-end text-center"><?php echo $akhir; ?></div>
                                    </div>
                                </div>

                            </div>
                        </a>
                    </div>
                <?php 
                    } 
                } else { 
                ?>
                    <div class="col-12 text-center py-5">
                        <img src="https://img.icons8.com/ios/100/ffffff/empty-box.png" alt="Belum ada data" style="width: 80px; opacity: 0.5;">
                        <p class="mt-3 text-muted">Belum ada lowongan penelitian atau pengabdian yang dibuka saat ini.</p>
                    </div>
                <?php } ?>
            </div>
            
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <div class="text-end mt-4">
                    <a href="semua_lowongan.php" class="text-white text-decoration-none">Lihat Selengkapnya</a>
                </div>
            <?php } ?>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
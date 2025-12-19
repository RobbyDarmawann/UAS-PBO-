<?php
session_start();
include 'koneksi.php';

// --- LOGIKA PENCARIAN & FILTER ---
$keyword = "";
$kategori = "";

// Query dasar (default)
$sql = "SELECT * FROM lowongan WHERE status='Aktif'";

// Cek apakah tombol cari ditekan
if (isset($_GET['cari'])) {
    // PERBAIKAN DI SINI: Gunakan "isset" atau "?? ''" untuk mencegah error
    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
    $kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";

    // Jika ada kata kunci pencarian
    if (!empty($keyword)) {
        $sql .= " AND judul LIKE '%$keyword%'";
    }

    // Jika ada kategori yang dipilih (Penelitian/Pengabdian)
    if (!empty($kategori)) {
        $sql .= " AND jenis = '$kategori'";
    }
}

$sql .= " ORDER BY id_lowongan DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Lowongan - SIMPAD</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        
        /* --- Navbar Style --- */
        .navbar {
            background-color: white;
            padding: 5px 0; /* UBAH INI: Kurangi dari 15px jadi 5px atau 0px */
            height: 80px;   /* OPSIONAL: Kunci tinggi navbar agar tetap stabil */
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .navbar-brand img {
            width: 250px;
            height: auto;
        }
        .brand-title { 
            font-size: 0.85rem; 
            font-weight: 700; 
            color: #000; 
            line-height: 1.1;
            margin-left: -80px;
         }
        .nav-link { color: #000 !important; font-weight: 500; margin-right: 15px; }
        .btn-login { background-color: #FFA500; color: white; font-weight: 600; padding: 8px 25px; border-radius: 5px; border: none; transition: 0.3s; }
        .btn-login:hover { background-color: #e69500; color: white; }

        /* Dropdown Profil */
        .profile-btn {
            background-color: #f8f9fa; border: 1px solid #ddd; padding: 8px 15px; border-radius: 30px;
            color: #333; font-weight: 600; display: flex; align-items: center; gap: 10px; text-decoration: none; transition: 0.3s;
        }
        .profile-btn:hover { background-color: #e9ecef; }
        .avatar-circle { width: 30px; height: 30px; background-color: #2b579a; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; }
        
        /* Header */
        .page-header {
            background-color: #2E8B57;
            color: white;
            padding: 60px 0;
            margin-bottom: 30px;
            text-align: center;
            background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/bg-rektorat.jpg');
            background-size: cover;
            background-position: center;
        }

        /* Search Box */
        .search-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-top: -60px; /* Efek floating di atas header */
            margin-bottom: 40px;
            position: relative;
            z-index: 10;
        }

        /* Card Style */
        .card-custom { background-color: white; color: black; border-radius: 10px; padding: 0; height: 100%; transition: transform 0.3s; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .card-custom:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .year-badge { font-weight: bold; margin-bottom: 0; display: block; font-size: 0.9rem; }
        .card-title-custom { font-size: 0.95rem; font-weight: 700; min-height: 40px; display: flex; align-items: flex-start; text-align: left; }
        .date-badge { display: block; color: white; padding: 5px; border-radius: 5px; font-size: 0.8rem; margin-top: 5px; font-weight: 500; text-align: center; }
        .bg-start { background-color: #32CD32; }
        .bg-end { background-color: #FF4500; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="Logo.png" alt="Logo"> 
                <div class="brand-title">
                    Sistem Informasi<br>Pengelolaan Penelitian dan Pengabdian<br>Dosen
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link fw-bold" href="index.php">Home</a></li>
                    
                    <?php if (isset($_SESSION['login'])) { 
                        $dashboardLink = ($_SESSION['role'] == 'admin') ? 'admin_dashboard.php' : 'dashboard.php';
                    ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $dashboardLink; ?>">Dashboard</a></li>
                    <?php } ?>

                    <li class="nav-item"><a class="nav-link" href="index.php#lowongan">Penelitian</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#lowongan">Pengabdian</a></li>
                    
                    <li class="nav-item ms-3">
                        <?php if (isset($_SESSION['login'])) { ?>
                            <div class="dropdown">
                                <a href="#" class="profile-btn dropdown-toggle" role="button" data-bs-toggle="dropdown">
                                    <div class="avatar-circle"><i class="bi bi-person-fill"></i></div>
                                    <?php echo strtok($_SESSION['nama'], " "); ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end mt-2 shadow">
                                    <li><span class="dropdown-header">Halo, <?php echo $_SESSION['nama']; ?></span></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo $dashboardLink; ?>">Dashboard Saya</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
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

    <div class="page-header">
        <div class="container">
            <h2 class="fw-bold">Daftar Lengkap Lowongan</h2>
            <p class="mb-0 opacity-75">Temukan kesempatan penelitian dan pengabdian yang sesuai dengan bidang Anda</p>
        </div>
    </div>

    <div class="container mb-5">
        
        <div class="search-container">
            <form action="" method="GET">
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="keyword" class="form-control border-start-0" placeholder="Cari judul kegiatan..." value="<?php echo $keyword; ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="kategori" class="form-select">
                            <option value="">-- Semua Kategori --</option>
                            <option value="Penelitian" <?php if($kategori == 'Penelitian') echo 'selected'; ?>>Penelitian</option>
                            <option value="Pengabdian" <?php if($kategori == 'Pengabdian') echo 'selected'; ?>>Pengabdian</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="cari" class="btn btn-success w-100 fw-bold">Cari</button>
                    </div>
                </div>
            </form>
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
                        <div class="card-custom overflow-hidden">
                            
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
                                    <span class="year-badge text-secondary"><?php echo $tahun; ?></span>
                                    <?php if($row['jenis'] == 'Penelitian'): ?>
                                        <span class="badge bg-primary" style="font-size: 0.65rem;">Penelitian</span>
                                    <?php else: ?>
                                        <span class="badge bg-success" style="font-size: 0.65rem;">Pengabdian</span>
                                    <?php endif; ?>
                                </div>

                                <div class="card-title-custom mb-3">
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
                    <img src="https://img.icons8.com/ios/100/cccccc/search--v1.png" alt="Not Found" class="mb-3" style="opacity: 0.5;">
                    <h5 class="text-muted">Data tidak ditemukan</h5>
                    <p class="text-secondary small">Coba gunakan kata kunci lain atau ubah filter kategori.</p>
                    <a href="semua_lowongan.php" class="btn btn-outline-secondary btn-sm mt-2">Reset Pencarian</a>
                </div>
            <?php } ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-secondary px-4">Kembali ke Halaman Utama</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
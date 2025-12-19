<?php
session_start();
include 'koneksi.php';

// 1. Cek Login User Dosen
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'dosen') {
    header("Location: login.php");
    exit;
}

$id_dosen = $_SESSION['user_id'];

// 2. Ambil Data Riwayat Proposal
$query = "SELECT proposal.*, lowongan.judul as judul_kegiatan, lowongan.jenis 
          FROM proposal 
          JOIN lowongan ON proposal.id_lowongan = lowongan.id_lowongan 
          WHERE proposal.id_dosen = '$id_dosen' 
          ORDER BY proposal.tgl_upload DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Dosen - SIMPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }
        
        /* Navbar */
        .navbar {
            padding: 5px 0; /* UBAH INI: Kurangi dari 15px jadi 5px atau 0px */
            height: 80px;   /* OPSIONAL: Kunci tinggi navbar agar tetap stabil */
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 15px;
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
        .nav-link { color: #555; font-weight: 500; margin: 0 10px; }
        .nav-link.active { color: #2E8B57; font-weight: 600; }

        /* Tabel Riwayat */
        .history-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-top: 20px;
            min-height: 400px;
        }
        
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .status-menunggu { background-color: #ffecb5; color: #664d03; }
        .status-diterima { background-color: #d1e7dd; color: #0f5132; }
        .status-ditolak { background-color: #f8d7da; color: #842029; }
        
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="Logo.png" alt="Logo">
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
                    
                    <li class="nav-item dropdown ms-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <span><?php echo strtok($_SESSION['nama'], " "); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><span class="dropdown-item-text text-muted small">NIP: <?php echo $_SESSION['nip']; ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold">Riwayat Proposal</h3>
            <a href="index.php#lowongan" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Ajukan Proposal Baru
            </a>
        </div>

        <div class="history-section">
            
            <?php if(mysqli_num_rows($result) > 0) { ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="40%">Judul Proposal</th>
                                <th width="20%">Jenis</th>
                                <th width="20%">Tanggal Upload</th>
                                <th width="15%">Status</th>
                                </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)) { 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo $row['judul_proposal']; ?></div>
                                    <small class="text-muted" style="font-size: 0.85rem;">
                                        <i class="bi bi-link-45deg"></i> <?php echo $row['judul_kegiatan']; ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if($row['jenis'] == 'Penelitian'): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 rounded-pill">Penelitian</span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill">Pengabdian</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-secondary">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?php echo date('d M Y', strtotime($row['tgl_upload'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                        $statusClass = '';
                                        if($row['status'] == 'Menunggu Verifikasi') $statusClass = 'status-menunggu';
                                        elseif($row['status'] == 'Diterima') $statusClass = 'status-diterima';
                                        else $statusClass = 'status-ditolak';
                                    ?>
                                    <span class="status-badge <?php echo $statusClass; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="text-center py-5 mt-4">
                    <div class="mb-3">
                        <i class="bi bi-folder2-open text-black-50 display-1"></i>
                    </div>
                    <h5 class="text-muted fw-bold">Belum ada riwayat proposal</h5>
                    <p class="text-secondary small mb-4">Anda belum mengajukan proposal penelitian atau pengabdian apapun.</p>
                    <a href="index.php" class="btn btn-primary px-4 rounded-pill">Mulai Ajukan Proposal</a>
                </div>
            <?php } ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
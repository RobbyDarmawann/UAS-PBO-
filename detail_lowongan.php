<?php
session_start();
include 'koneksi.php';

// 1. Cek Login (Gatekeeper)
if (!isset($_SESSION['login'])) {
    // --- PERBAIKAN DISINI ---
    // Sebelum menyuruh login, simpan dulu link tujuan user ke dalam Session
    $id_tujuan = $_GET['id'];
    $_SESSION['url_tujuan'] = 'detail_lowongan.php?id=' . $id_tujuan;

    echo "<script>
            alert('Silakan login terlebih dahulu untuk melihat detail lowongan!');
            window.location='login.php';
          </script>";
    exit;
}
// ... sisa kode di bawah tetap sama ...

// 2. Ambil ID dari URL
$id = $_GET['id'];

// 3. Ambil data dari Database
$query = mysqli_query($conn, "SELECT * FROM lowongan WHERE id_lowongan='$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan (misal user iseng ganti ID di URL)
if (!$data) {
    echo "<script>alert('Lowongan tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['judul']; ?> - SIMPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
        }
        .header-detail {
            background-color: white;
            padding: 40px 0;
            border-bottom: 1px solid #ddd;
            margin-bottom: 30px;
        }
        .badge-custom {
            font-size: 0.9rem;
            padding: 8px 15px;
            border-radius: 5px;
        }
        .badge-penelitian { background-color: #2b579a; color: white; }
        .badge-pengabdian { background-color: #5cb85c; color: white; }
        
        .card-info {
            background: white;
            border: none;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .info-label {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 5px;
        }
        .info-value {
            font-weight: 600;
            font-size: 1.1rem;
            color: #333;
        }

        .btn-download {
            background-color: #e9ecef;
            color: #333;
            border: none;
            width: 100%;
            text-align: left;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-download:hover {
            background-color: #dee2e6;
            color: #000;
        }

        .btn-ajukan {
            background-color: #5cb85c; /* Hijau */
            color: white;
            font-weight: bold;
            padding: 15px;
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            margin-top: 20px;
            display: block;
            text-align: center;
            text-decoration: none;
        }
        .btn-ajukan:hover {
            background-color: #4cae4c;
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="index.php">SIMPAD</a>
            <div class="ms-auto">
                <span class="text-muted small me-3">Login sebagai: <strong><?php echo $_SESSION['nama']; ?></strong></span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>

    <section class="header-detail">
        <div class="container">
            <span class="badge <?php echo ($data['jenis'] == 'Penelitian') ? 'badge-penelitian' : 'badge-pengabdian'; ?> mb-3">
                <?php echo $data['jenis']; ?>
            </span>
            <h2 class="fw-bold"><?php echo $data['judul']; ?></h2>
            
            <div class="d-flex gap-4 mt-3 text-secondary">
                <small><i class="bi bi-calendar-check me-1"></i> Dibuka: <?php echo date('d F Y', strtotime($data['tgl_mulai'])); ?></small>
                <small><i class="bi bi-calendar-x me-1"></i> Ditutup: <span class="text-danger"><?php echo date('d F Y', strtotime($data['tgl_akhir'])); ?></span></small>
                <small><i class="bi bi-cash-stack me-1"></i> Dana: <?php echo $data['dana']; ?></small>
            </div>
        </div>
    </section>

    <div class="container mb-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card-info mb-4">
                    <h5 class="fw-bold mb-3">Deskripsi Kegiatan</h5>
                    <p style="text-align: justify; line-height: 1.8; color: #555;">
                        <?php echo nl2br($data['deskripsi']); ?>
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">Persyaratan</h5>
                    <ul class="text-secondary" style="line-height: 1.8;">
                        <li>Dosen Tetap Universitas Negeri Gorontalo.</li>
                        <li>Memiliki NIDN/NIDK.</li>
                        <li>Memiliki rekam jejak publikasi SINTA 3-6 (Khusus Penelitian).</li>
                        <li>Usulan harus orisinal dan memiliki kebaruan.</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-info">
                    <h5 class="fw-bold mb-3">Dokumen Pendukung</h5>
                    <p class="small text-muted">Unduh panduan lengkap sebelum mengajukan proposal.</p>
                    
                    <a href="assets/uploads/<?php echo $data['file_panduan']; ?>" target="_blank" class="btn-download">
                        <span>
                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i> 
                            Panduan_Lengkap.pdf
                        </span>
                        <i class="bi bi-download"></i>
                    </a>

                    <hr class="my-4">

                    <a href="pengajuan_proposal.php?id=<?php echo $data['id_lowongan']; ?>" class="btn-ajukan">
                        <i class="bi bi-send-check me-2"></i> Ajukan Proposal Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

// 1. Cek Login Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// --- LOGIKA: VERIFIKASI PROPOSAL ---
if (isset($_POST['verifikasi_proposal'])) {
    $id_proposal = $_POST['id_proposal'];
    $status_baru = $_POST['status']; // 'Diterima' atau 'Ditolak'
    $alasan = $_POST['alasan_tolak']; // Opsional

    $query_update = "UPDATE proposal SET status='$status_baru', alasan_tolak='$alasan' WHERE id_proposal='$id_proposal'";
    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Status proposal berhasil diperbarui!'); window.location='admin_dashboard.php?page=proposal';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui status!');</script>";
    }
}

// --- LOGIKA: HAPUS LOWONGAN ---
if (isset($_GET['hapus_lowongan'])) {
    $id = $_GET['hapus_lowongan'];
    mysqli_query($conn, "DELETE FROM lowongan WHERE id_lowongan='$id'");
    echo "<script>alert('Lowongan dihapus!'); window.location='admin_dashboard.php?page=lowongan';</script>";
}

// Menentukan Halaman Aktif (Default: Proposal)
$page = isset($_GET['page']) ? $_GET['page'] : 'proposal';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - SIMPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        
        /* Sidebar Styles */
        .sidebar {
            min-height: 100vh;
            background: #212529;
            color: white;
            padding-top: 20px;
        }
        .sidebar-brand { font-size: 1.5rem; font-weight: bold; text-align: center; margin-bottom: 30px; display: block; color: white; text-decoration: none; }
        .nav-link-custom { color: #aaa; padding: 12px 20px; display: block; text-decoration: none; border-left: 4px solid transparent; transition: 0.3s; }
        .nav-link-custom:hover, .nav-link-custom.active { background: #343a40; color: white; border-left-color: #2E8B57; }
        
        /* Content Area */
        .content-area { padding: 30px; }
        .card-custom { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        
        .status-menunggu { background: #fff3cd; color: #856404; }
        .status-diterima { background: #d4edda; color: #155724; }
        .status-ditolak { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-2 sidebar p-0">
            <a href="index.php" class="sidebar-brand">SIMPAD <span class="text-success">ADMIN</span></a>
            
            <nav>
                <div class="small text-uppercase text-secondary fw-bold px-3 mb-2">Menu Utama</div>
                <a href="admin_dashboard.php?page=proposal" class="nav-link-custom <?php echo ($page=='proposal')?'active':''; ?>">
                    <i class="bi bi-file-earmark-check me-2"></i> Verifikasi Proposal
                </a>
                <a href="admin_dashboard.php?page=lowongan" class="nav-link-custom <?php echo ($page=='lowongan')?'active':''; ?>">
                    <i class="bi bi-briefcase me-2"></i> Kelola Lowongan
                </a>
                
                <div class="small text-uppercase text-secondary fw-bold px-3 mb-2 mt-4">Akun</div>
                <a href="logout.php" class="nav-link-custom text-danger">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </a>
            </nav>
        </div>

        <div class="col-md-10 content-area">
            
            <?php if ($page == 'proposal') { 
                // Query mengambil data proposal + nama dosen + judul lowongan
                $query_prop = "SELECT p.*, d.nama_lengkap, l.judul as judul_lowongan 
                               FROM proposal p 
                               JOIN dosen d ON p.id_dosen = d.id_dosen 
                               JOIN lowongan l ON p.id_lowongan = l.id_lowongan 
                               ORDER BY p.tgl_upload DESC";
                $res_prop = mysqli_query($conn, $query_prop);
            ?>
                <h3 class="fw-bold mb-4">Verifikasi Proposal Masuk</h3>
                
                <div class="card card-custom p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Dosen Pengusul</th>
                                    <th>Judul Proposal & Skema</th>
                                    <th>File</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no=1;
                                if(mysqli_num_rows($res_prop) > 0) {
                                    while($row = mysqli_fetch_assoc($res_prop)) { 
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo $row['nama_lengkap']; ?></div>
                                        <small class="text-muted">ID: <?php echo $row['id_dosen']; ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary"><?php echo $row['judul_proposal']; ?></div>
                                        <small class="text-muted"><i class="bi bi-tag"></i> <?php echo $row['judul_lowongan']; ?></small>
                                    </td>
                                    <td>
                                        <a href="assets/uploads/file_proposal/<?php echo $row['file_proposal']; ?>" target="_blank" class="btn btn-sm btn-outline-dark">
                                            <i class="bi bi-file-pdf"></i> Unduh
                                        </a>
                                    </td>
                                    <td>
                                        <?php 
                                            $cls = 'status-menunggu';
                                            if($row['status']=='Diterima') $cls = 'status-diterima';
                                            if($row['status']=='Ditolak') $cls = 'status-ditolak';
                                        ?>
                                        <span class="status-badge <?php echo $cls; ?>"><?php echo $row['status']; ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalTerima<?php echo $row['id_proposal']; ?>" title="Terima">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalTolak<?php echo $row['id_proposal']; ?>" title="Tolak">
                                            <i class="bi bi-x-lg"></i>
                                        </button>

                                        <div class="modal fade" id="modalTerima<?php echo $row['id_proposal']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Penerimaan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id_proposal" value="<?php echo $row['id_proposal']; ?>">
                                                            <input type="hidden" name="status" value="Diterima">
                                                            <p>Apakah Anda yakin ingin <strong>MENERIMA</strong> proposal ini?</p>
                                                            <p class="text-muted small">Dosen akan dapat mengunduh kontrak setelah ini.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" name="verifikasi_proposal" class="btn btn-success">Ya, Terima Proposal</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="modalTolak<?php echo $row['id_proposal']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Penolakan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id_proposal" value="<?php echo $row['id_proposal']; ?>">
                                                            <input type="hidden" name="status" value="Ditolak">
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Alasan Penolakan</label>
                                                                <textarea name="alasan_tolak" class="form-control" rows="3" required placeholder="Contoh: Metodologi kurang jelas..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" name="verifikasi_proposal" class="btn btn-danger">Tolak Proposal</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                                <?php } 
                                } else { echo "<tr><td colspan='6' class='text-center py-4'>Belum ada proposal masuk.</td></tr>"; }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php } elseif ($page == 'lowongan') { 
                $query_low = "SELECT * FROM lowongan ORDER BY id_lowongan DESC";
                $res_low = mysqli_query($conn, $query_low);
            ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold">Manajemen Lowongan</h3>
                    <a href="tambah_lowongan.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Baru</a>
                </div>

                <div class="card card-custom p-4">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Judul Kegiatan</th>
                                <th>Jenis</th>
                                <th>Dana</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; while($row = mysqli_fetch_assoc($res_low)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo $row['judul']; ?></strong></td>
                                <td>
                                    <span class="badge <?php echo ($row['jenis']=='Penelitian')?'bg-primary':'bg-success'; ?>">
                                        <?php echo $row['jenis']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['dana']; ?></td>
                                <td>
                                    <small><?php echo date('d/m/y', strtotime($row['tgl_mulai'])); ?> - <?php echo date('d/m/y', strtotime($row['tgl_akhir'])); ?></small>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo $row['status']; ?></span></td>
                                <td>
                                    <a href="admin_dashboard.php?hapus_lowongan=<?php echo $row['id_lowongan']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
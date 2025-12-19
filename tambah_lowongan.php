<?php
session_start();
include 'koneksi.php';

// Cek Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Proses Simpan Data
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $jenis = $_POST['jenis'];
    $deskripsi = $_POST['deskripsi'];
    $dana = $_POST['dana'];
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_akhir = $_POST['tgl_akhir'];
    
    // Upload Gambar
    $gambarName = $_FILES['gambar']['name'];
    $gambarTmp = $_FILES['gambar']['tmp_name'];
    $gambarBaru = time() . '_' . $gambarName; // Rename agar unik
    move_uploaded_file($gambarTmp, 'assets/uploads/' . $gambarBaru);

    // Upload File Panduan (PDF)
    $pdfName = $_FILES['file_panduan']['name'];
    $pdfTmp = $_FILES['file_panduan']['tmp_name'];
    $pdfBaru = time() . '_' . $pdfName;
    move_uploaded_file($pdfTmp, 'assets/uploads/' . $pdfBaru);

    $query = "INSERT INTO lowongan (judul, jenis, deskripsi, dana, tgl_mulai, tgl_akhir, file_panduan, gambar, status)
              VALUES ('$judul', '$jenis', '$deskripsi', '$dana', '$tgl_mulai', '$tgl_akhir', '$pdfBaru', '$gambarBaru', 'Aktif')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Lowongan berhasil ditambahkan!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Lowongan - SIMPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Form Tambah Lowongan Baru</h5>
        </div>
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label>Judul Kegiatan</label>
                    <input type="text" name="judul" class="form-control" required placeholder="Contoh: Riset Akselerasi Publikasi Nasional 2025">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Jenis Kegiatan</label>
                        <select name="jenis" class="form-select" required>
                            <option value="Penelitian">Penelitian</option>
                            <option value="Pengabdian">Pengabdian</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Total Dana (Rp)</label>
                        <input type="text" name="dana" class="form-control" required placeholder="Contoh: 15.000.000">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tanggal Berakhir</label>
                        <input type="date" name="tgl_akhir" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Upload Gambar Cover (JPG/PNG)</label>
                    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png" required>
                    <small class="text-muted">Gambar ini akan muncul di Halaman Depan.</small>
                </div>

                <div class="mb-3">
                    <label>Upload File Panduan (PDF)</label>
                    <input type="file" name="file_panduan" class="form-control" accept=".pdf" required>
                </div>

                <hr>
                <button type="submit" name="simpan" class="btn btn-success px-4">Simpan Data</button>
                <a href="admin_dashboard.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
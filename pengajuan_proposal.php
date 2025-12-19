<?php
session_start();
include 'koneksi.php';

// 1. Cek Login & Role Dosen
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'dosen') {
    header("Location: login.php");
    exit;
}

// 2. Ambil ID Lowongan dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id_lowongan = $_GET['id'];
$id_dosen = $_SESSION['user_id'];

// 3. Ambil Informasi Lowongan (Untuk ditampilkan di form)
$query_lowongan = mysqli_query($conn, "SELECT * FROM lowongan WHERE id_lowongan='$id_lowongan'");
$data_lowongan = mysqli_fetch_assoc($query_lowongan);

// Jika lowongan tidak ditemukan
if (!$data_lowongan) {
    echo "<script>alert('Data lowongan tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 4. Proses Simpan Proposal
if (isset($_POST['kirim_proposal'])) {
    $judul_proposal = mysqli_real_escape_string($conn, $_POST['judul_proposal']);
    
    // Upload File Proposal (PDF Only)
    $fileName = $_FILES['file_proposal']['name'];
    $fileTmp = $_FILES['file_proposal']['tmp_name'];
    $fileSize = $_FILES['file_proposal']['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validasi Ekstensi
    if ($fileExt != "pdf" && $fileExt != "docx") {
        echo "<script>alert('Hanya file PDF atau DOCX yang diperbolehkan!');</script>";
    } elseif ($fileSize > 10000000) { // Max 10MB
        echo "<script>alert('Ukuran file terlalu besar (Maks 10MB)!');</script>";
    } else {
        // Rename File agar unik (NIP_IDLowongan_Time.pdf)
        $newFileName = $_SESSION['nip'] . "_" . $id_lowongan . "_" . time() . "." . $fileExt;
        $uploadPath = 'assets/uploads/file_proposal/' . $newFileName;

        if (move_uploaded_file($fileTmp, $uploadPath)) {
            // Insert ke Database
            $query_insert = "INSERT INTO proposal (id_dosen, id_lowongan, judul_proposal, file_proposal, status) 
                             VALUES ('$id_dosen', '$id_lowongan', '$judul_proposal', '$newFileName', 'Menunggu Verifikasi')";
            
            if (mysqli_query($conn, $query_insert)) {
                // Tampilkan Alert Sukses sesuai Referensi 
                echo "<script>
                        alert('Proposal Berhasil Di Ajukan!'); 
                        window.location='dashboard.php'; 
                      </script>";
                exit;
            } else {
                echo "<script>alert('Gagal menyimpan ke database: " . mysqli_error($conn) . "');</script>";
            }
        } else {
            echo "<script>alert('Gagal mengupload file!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Proposal - SIMPAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Menggunakan background gambar rektorat agar konsisten dengan halaman lain */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('assets/bg-rektorat.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            /* Warna putih sedikit transparan agar elegan */
            background-color: rgba(255, 255, 255, 0.95);
            padding: 35px;
            border-radius: 15px;
            width: 100%;
            
            /* UBAH INI: Mengecilkan lebar form agar lebih ramping */
            max-width: 550px; 
            
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .form-title {
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
            text-align: center; /* Judul di tengah agar rapi */
            font-size: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .form-control {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        
        .form-control:focus {
            background-color: white;
            border-color: #5cb85c;
            box-shadow: 0 0 0 3px rgba(92, 184, 92, 0.1);
        }

        /* Styling Input Readonly (Nama Kegiatan & Jenis) */
        input[readonly] {
            background-color: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }

        /* Area Upload */
        .upload-area {
            border: 2px dashed #bbb;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            background-color: #fafafa;
            transition: 0.3s;
            cursor: pointer;
            margin-bottom: 20px;
        }
        .upload-area:hover {
            border-color: #5cb85c;
            background-color: #f0fff4;
        }
        
        .btn-batal {
            background-color: transparent;
            color: #6c757d;
            border: 1px solid #ced4da;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-batal:hover {
            background-color: #e2e6ea;
            color: #333;
        }

        .btn-submit {
            background-color: #5cb85c; /* Hijau */
            color: white;
            border: none;
            padding: 10px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-submit:hover { 
            background-color: #4cae4c; 
            box-shadow: 0 4px 10px rgba(76, 174, 76, 0.4);
        }

    </style>
</head>
<body>

    <div class="form-container">
        <h3 class="form-title">Formulir Pengajuan Proposal</h3>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text" class="form-control" value="<?php echo $data_lowongan['judul']; ?>" readonly style="background-color: #ccc;">
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Usulan</label>
                <input type="text" class="form-control" value="<?php echo $data_lowongan['jenis']; ?>" readonly style="background-color: #ccc;">
            </div>

            <div class="mb-4">
                <label class="form-label">Judul Usulan (Proposal)</label>
                <textarea name="judul_proposal" class="form-control" rows="3" placeholder="Masukkan Judul Proposal Anda..." required></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Upload File Proposal (PDF/DOCX)</label>
                <div class="upload-area">
                    <i class="bi bi-cloud-arrow-up display-4 text-secondary"></i>
                    <p class="mt-2 text-muted">Klik untuk memilih file atau tarik file ke sini.</p>
                    <input type="file" name="file_proposal" class="form-control" accept=".pdf,.docx" required>
                    <small class="text-danger">*Maksimal 10MB</small>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="detail_lowongan.php?id=<?php echo $id_lowongan; ?>" class="btn-batal">Batal</a>
                
                <button type="submit" name="kirim_proposal" class="btn-submit">
                    Ajukan Proposal
                </button>
            </div>

        </form>
    </div>

</body>
</html>
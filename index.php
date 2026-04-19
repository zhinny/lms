<?php 
include 'koneksi.php'; 

// 1. Logika Reset Nama (Jika user klik Ganti Nama)
if(isset($_GET['reset'])) {
    setcookie("nama_user", "", time() - 3600, "/"); 
    header("Location: index.php");
    exit();
}

// 2. Cek apakah ada nama yang tersimpan di Cookie
$nama_tersimpan = isset($_COOKIE['nama_user']) ? $_COOKIE['nama_user'] : '';

// 3. Logika Upload Tugas
if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_murid']);
    $nama_file = $_FILES['file_tugas']['name'];
    $tmp_file = $_FILES['file_tugas']['tmp_name'];
    
    // Menghindari duplikasi nama file dengan timestamp
    $nama_file_baru = time() . "_" . $nama_file;
    
    // Buat folder uploads jika belum ada
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }
    
    $tujuan = "uploads/" . $nama_file_baru;

    if (move_uploaded_file($tmp_file, $tujuan)) {
        // Simpan ke database (Asumsi ID Tugas 1)
        $query = "INSERT INTO pengumpulan (id_tugas, nama_murid, nama_file) VALUES (1, '$nama', '$nama_file_baru')";
        if (mysqli_query($koneksi, $query)) {
            
            // Simpan nama ke Cookie agar user tidak perlu ketik lagi (Berlaku 30 hari)
            setcookie("nama_user", $nama, time() + (86400 * 30), "/");

            echo "<script>alert('Berhasil! Tugas lo udah kekirim.'); window.location='index.php';</script>";
        }
    } else {
        $error_msg = "Gagal mengunggah file. Cek folder uploads!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumpul Tugas - LMS</title>
    <style>
        :root {
            --primary: #4361ee;
            --primary-hover: #3f37c9;
            --bg: #f8f9fa;
            --text: #2b2d42;
            --card-bg: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: var(--card-bg);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
        }

        h2 {
            margin-top: 0;
            font-size: 26px;
            text-align: center;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 30px;
        }

        .info-user {
            background: #eef2ff;
            color: var(--primary);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border: 1px dashed var(--primary);
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #4a4e69;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(67, 97, 238, 0.3);
        }

        .error-text {
            color: #e71d36;
            font-size: 14px;
            text-align: center;
            margin-bottom: 15px;
        }

        .footer-links {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
        }

        .footer-links a {
            color: #6c757d;
            text-decoration: none;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        .reset-btn {
            color: #ef4444 !important;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🚀 LMS Powri</h2>

    <?php if($nama_tersimpan): ?>
        <div class="info-user">
            Halo, <strong><?= htmlspecialchars($nama_tersimpan) ?></strong>!<br>
            <small>Nama lo otomatis keisi, tinggal upload file aja.</small>
        </div>
    <?php endif; ?>

    <?php if(isset($error_msg)) echo "<p class='error-text'>$error_msg</p>"; ?>

    <form action="index.php" method="POST" enctype="multipart/form-data">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_murid" 
               value="<?= $nama_tersimpan ?>" 
               <?= ($nama_tersimpan != '') ? 'readonly style="background:#f3f4f6; color:#6b7280;"' : 'required' ?> 
               placeholder="Masukin nama lo anjing!!">
        
        <label>Pilih File Tugas</label>
        <input type="file" name="file_tugas" required>
        
        <button type="submit" name="submit">Kirim Tugas Sekarang</button>
    </form>

    <div class="footer-links">
        <?php if($nama_tersimpan): ?>
            <a href="index.php?reset=1" class="reset-btn">Bukan lo? Ganti Nama</a>
            <br><br>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
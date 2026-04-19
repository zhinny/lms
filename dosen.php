<?php 
session_start();

// Proteksi Halaman: Jika belum login, tendang ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Dosen - Daftar Tugas</title>
    <style>
        :root {
            --primary: #4361ee;
            --bg: #f8f9fa;
            --text: #2b2d42;
            --white: #ffffff;
            --danger: #ef4444;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: var(--white);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f2f5;
            padding-bottom: 15px;
        }

        h2 {
            margin: 0;
            color: var(--primary);
            font-size: 24px;
        }

        .btn-logout {
            background-color: var(--danger);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background-color: #dc2626;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            text-align: left;
            padding: 15px;
            background-color: #fcfcfc;
            color: #6b7280;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #f0f2f5;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f2f5;
            font-size: 15px;
        }

        tr:hover {
            background-color: #f9fafb;
        }

        .btn-download {
            background-color: var(--primary);
            color: white;
            padding: 6px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-download:hover {
            background-color: #3f37c9;
            transform: scale(1.05);
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
        }

        .timestamp {
            font-size: 13px;
            color: #6b7280;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
        }

        .back-btn:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Daftar Tugas Masuk 📚</h2>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin mau keluar?')">Keluar</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Murid</th>
                <th>Waktu Kirim</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM pengumpulan ORDER BY waktu_kirim DESC");
            
            if (mysqli_num_rows($data) > 0) {
                while($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td style="font-weight: 600;"><?= htmlspecialchars($d['nama_murid']); ?></td>
                    <td class="timestamp"><?= date('d M Y - H:i', strtotime($d['waktu_kirim'])); ?></td>
                    <td style="text-align: center;">
                        <a href="uploads/<?= $d['nama_file']; ?>" class="btn-download" download>Download File</a>
                    </td>
                </tr>
                <?php 
                } 
            } else {
                echo "<tr><td colspan='4' class='empty-state'>Belum ada tugas yang masuk nih.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="index.php" class="back-btn">← Halaman Depan</a>
</div>

</body>
</html>
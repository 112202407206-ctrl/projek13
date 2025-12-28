<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");
$nourut = 0;

// Ambil pesan sukses jika ada
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Sistem Informasi Akademik</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .user-info {
            position: absolute;
            top: 20px;
            right: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 10px 20px;
            border-radius: 50px;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .user-info a {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 15px;
            border-radius: 20px;
            transition: all 0.3s ease;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .user-info a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        
        .export-btn {
            padding: 10px 25px;
            background: #48bb78;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        
        .export-btn:hover {
            background: #38a169;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(72, 187, 120, 0.4);
        }
        
        .table-actions {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .action-group {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1400px; position: relative;">
        <div class="user-info">
            <i data-lucide="user-circle" style="width:20px; height:20px;"></i>
            <span><?= htmlspecialchars($_SESSION['nama'] ?? $_SESSION['username']) ?></span>
            <a href="logout.php">
                <i data-lucide="log-out" style="width:16px; height:16px;"></i>
                Logout
            </a>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2><i data-lucide="users" style="display:inline-block; vertical-align:middle; margin-right:10px;"></i>Daftar Data Mahasiswa</h2>
            </div>
            
            <?php if ($success): ?>
                <div class="success-message" style="margin-bottom: 20px;">
                    <i data-lucide="check-circle" style="width:20px; height:20px;"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>
            
            <div class="table-actions">
                <div class="action-group">
                    <a href="tambahDataMhs.php" class="btn-add">
                        <i data-lucide="plus-circle" style="width:18px; height:18px;"></i>
                        Tambah Data Baru
                    </a>
                    <a href="cetakDataMhsPdf.php" class="export-btn" target="_blank">
                        <i data-lucide="file-text" style="width:18px; height:18px;"></i>
                        Export PDF
                    </a>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Jml Sdr</th>
                        <th>Alamat</th>
                        <th>Kota</th>
                        <th>JK</th>
                        <th>Status</th>
                        <th>Hobi</th>
                        <th>Email</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($data)): ?>
                            <?php $nourut++; ?>
                            <tr>
                                <td><?= $nourut ?></td>
                                <td><?= htmlspecialchars($row['nim']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['tempatLahir']) ?></td>
                                <td><?= htmlspecialchars($row['tanggalLahir']) ?></td>
                                <td><?= htmlspecialchars($row['jmlSaudara']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                <td><?= htmlspecialchars($row['kota']) ?></td>
                                <td><?= htmlspecialchars($row['jenisKelamin']) ?></td>
                                <td><?= htmlspecialchars($row['statusKeluarga']) ?></td>
                                <td><?= htmlspecialchars($row['hobi']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td>
                                    <div class="action-links">
                                        <a href="koreksiDataMhs.php?kode=<?= $row['id'] ?>" class="btn-edit">
                                            <i data-lucide="edit-3" style="width:14px; height:14px; display:inline-block; vertical-align:middle; margin-right:4px;"></i>
                                            Edit
                                        </a>
                                        <a href="hapusDataMhs.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i data-lucide="trash-2" style="width:14px; height:14px; display:inline-block; vertical-align:middle; margin-right:4px;"></i>
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="13" style="text-align: center; padding: 40px; color: #718096;">
                                <i data-lucide="inbox" style="width:48px; height:48px; margin:0 auto 15px; display:block; color:#cbd5e0;"></i>
                                <p style="font-size: 18px; margin-bottom: 10px; font-weight:600;">Tidak ada data</p>
                                <p style="font-size: 14px;">Silakan tambahkan data mahasiswa baru</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

require "koneksi.php";
$id = $_GET['kode'];
$sql = "SELECT * FROM mhs WHERE id='$id'";
$qry = mysqli_query($koneksi, $sql);
$row1 = mysqli_fetch_assoc($qry);

// Tampilkan error jika ada
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2><i data-lucide="edit" style="display:inline-block; vertical-align:middle; margin-right:10px;"></i>Edit Data Mahasiswa</h2>
                <p>Perbaiki data mahasiswa yang perlu diubah</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i data-lucide="alert-circle" style="width:20px; height:20px;"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>
            
            <form action="simpanKoreksiDataMhs.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id ?>">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nim">NIM *</label>
                        <input type="text" id="nim" name="nim" value="<?php echo htmlspecialchars($row1['nim'])?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($row1['nama'])?>" required>
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="tempatLahir">Tempat Lahir *</label>
                        <input type="text" id="tempatLahir" name="tempatLahir" value="<?php echo htmlspecialchars($row1['tempatLahir'])?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggalLahir">Tanggal Lahir *</label>
                        <input type="date" id="tanggalLahir" name="tanggalLahir" value="<?php echo htmlspecialchars($row1['tanggalLahir'])?>" required>
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="jumlahSaudara">Jumlah Saudara *</label>
                        <input type="number" id="jumlahSaudara" name="jumlahSaudara" value="<?php echo htmlspecialchars($row1['jmlSaudara'])?>" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="kota">Kota *</label>
                        <select id="kota" name="kota" required>
                            <option value="Semarang" <?= ($row1['kota']=='Semarang') ? 'selected' : ''; ?>>Semarang</option>
                            <option value="Solo" <?= ($row1['kota']=='Solo') ? 'selected' : ''; ?>>Solo</option>
                            <option value="Brebes" <?= ($row1['kota']=='Brebes') ? 'selected' : ''; ?>>Brebes</option>
                            <option value="Kudus" <?= ($row1['kota']=='Kudus') ? 'selected' : ''; ?>>Kudus</option>
                            <option value="Demak" <?= ($row1['kota']=='Demak') ? 'selected' : ''; ?>>Demak</option>
                            <option value="Salatiga" <?= ($row1['kota']=='Salatiga') ? 'selected' : ''; ?>>Salatiga</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group form-grid-full">
                    <label for="alamat">Alamat *</label>
                    <textarea id="alamat" name="alamat" rows="4" required><?php echo htmlspecialchars($row1['alamat'])?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Jenis Kelamin *</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="jenisKelamin" value="Pria" <?= ($row1['jenisKelamin']=='Pria') ? 'checked' : ''; ?> required> Pria
                        </label>
                        <label>
                            <input type="radio" name="jenisKelamin" value="Wanita" <?= ($row1['jenisKelamin']=='Wanita') ? 'checked' : ''; ?> required> Wanita
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Status Keluarga *</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="statusKeluarga" value="Belum Menikah" <?= ($row1['statusKeluarga']=='Belum Menikah') ? 'checked' : ''; ?> required> Belum Menikah
                        </label>
                        <label>
                            <input type="radio" name="statusKeluarga" value="Menikah" <?= ($row1['statusKeluarga']=='Menikah') ? 'checked' : ''; ?> required> Menikah
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Hobi (boleh lebih dari satu)</label>
                    <div class="checkbox-group">
                        <?php
                        $hobi_dr_db = $row1['hobi'];
                        $hobi_array = explode(',', $hobi_dr_db);
                        $semua_hobi = ["Membaca", "Olahraga", "Musik", "Traveling"];
                        foreach ($semua_hobi as $hobi) {
                            $is_checked = in_array($hobi, $hobi_array) ? 'checked' : '';
                            echo "<label>";
                            echo "<input type='checkbox' name='hobi[]' value='$hobi' $is_checked>";
                            echo "$hobi</label>";
                        }
                        ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row1['email'])?>" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i data-lucide="check-circle" style="display:inline-block; vertical-align:middle; margin-right:8px; width:18px; height:18px;"></i>
                        Update Data
                    </button>
                    <a href="tampilDataMhs.php" class="btn-secondary" style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center; gap:8px;">
                        <i data-lucide="x-circle" style="width:18px; height:18px;"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
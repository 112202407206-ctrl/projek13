<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Tampilkan error jika ada
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';

// Hapus session message setelah ditampilkan
unset($_SESSION['error']);
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2><i data-lucide="user-plus" style="display:inline-block; vertical-align:middle; margin-right:10px;"></i>Form Input Mahasiswa</h2>
                <p>Silakan lengkapi data mahasiswa dengan benar</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i data-lucide="alert-circle" style="width:20px; height:20px;"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <i data-lucide="check-circle" style="width:20px; height:20px;"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>
            
            <form action="simpanDataMhs.php" method="POST" id="formMahasiswa">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nim">NIM *</label>
                        <input type="text" id="nim" name="nim" placeholder="Masukkan NIM" required>
                        <small id="nimError" style="color: #f56565; display: none; margin-top: 5px;">NIM sudah terdaftar!</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="tempatLahir">Tempat Lahir *</label>
                        <input type="text" id="tempatLahir" name="tempatLahir" placeholder="Masukkan tempat lahir" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggalLahir">Tanggal Lahir *</label>
                        <input type="date" id="tanggalLahir" name="tanggalLahir" required>
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="jmlSaudara">Jumlah Saudara *</label>
                        <input type="number" id="jmlSaudara" name="jmlSaudara" placeholder="0" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="kota">Kota *</label>
                        <select id="kota" name="kota" required>
                            <option value="">Pilih Kota</option>
                            <option value="Semarang">Semarang</option>
                            <option value="Solo">Solo</option>
                            <option value="Brebes">Brebes</option>
                            <option value="Kudus">Kudus</option>
                            <option value="Demak">Demak</option>
                            <option value="Salatiga">Salatiga</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group form-grid-full">
                    <label for="alamat">Alamat *</label>
                    <textarea id="alamat" name="alamat" rows="4" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Jenis Kelamin *</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="jk" value="Pria" required> Pria
                        </label>
                        <label>
                            <input type="radio" name="jk" value="Wanita" required> Wanita
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Status Keluarga *</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="statusKeluarga" value="Belum Menikah" required> Belum Menikah
                        </label>
                        <label>
                            <input type="radio" name="statusKeluarga" value="Menikah" required> Menikah
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Hobi (boleh lebih dari satu)</label>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
                        </label>
                        <label>
                            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
                        </label>
                        <label>
                            <input type="checkbox" name="hobi[]" value="Musik"> Musik
                        </label>
                        <label>
                            <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
                        </label>
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 10 karakter" required minlength="10">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i data-lucide="save" style="display:inline-block; vertical-align:middle; margin-right:8px; width:18px; height:18px;"></i>
                        Simpan Data
                    </button>
                    <a href="tampilDataMhs.php" class="btn-secondary" style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center; gap:8px;">
                        <i data-lucide="arrow-left" style="width:18px; height:18px;"></i>
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
        
        // Check NIM availability dengan AJAX
        const nimInput = document.getElementById('nim');
        const nimError = document.getElementById('nimError');
        const form = document.getElementById('formMahasiswa');
        let nimAvailable = true;
        
        nimInput.addEventListener('blur', function() {
            const nim = this.value.trim();
            
            if (nim === '') return;
            
            // AJAX request untuk cek NIM
            fetch('cekNim.php?nim=' + encodeURIComponent(nim))
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        nimError.style.display = 'block';
                        nimInput.style.borderColor = '#f56565';
                        nimAvailable = false;
                    } else {
                        nimError.style.display = 'none';
                        nimInput.style.borderColor = '#48bb78';
                        nimAvailable = true;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
        
        // Validasi sebelum submit
        form.addEventListener('submit', function(e) {
            if (!nimAvailable) {
                e.preventDefault();
                alert('NIM sudah terdaftar! Silakan gunakan NIM lain.');
                nimInput.focus();
            }
        });
    </script>
</body>
</html>
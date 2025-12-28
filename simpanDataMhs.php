<?php
session_start();
include "koneksi.php";

// Fungsi sanitasi
function bersih($data){
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil data dari form
$xnim = bersih($_POST['nim']?? '');
$xnama = bersih($_POST['nama']?? '');
$xtempatLahir = bersih($_POST['tempatLahir']?? '');
$xtanggalLahir = bersih($_POST['tanggalLahir']?? '');
$xjmlSaudara = bersih($_POST['jmlSaudara']?? '');
$xalamat = bersih($_POST['alamat']?? '');
$xkota = bersih($_POST['kota']?? '');
$xjk = bersih($_POST['jk']?? '');
$xstatusKeluarga = bersih($_POST['statusKeluarga']?? '');
$xhobi = isset($_POST['hobi']) ? implode(",", $_POST['hobi']) : "";
$xemail = bersih($_POST['email']?? '');
$xraw_password = bersih($_POST['password'] ?? '');

// Cek apakah NIM sudah ada
$check_sql = "SELECT COUNT(*) as count FROM mhs WHERE nim = ?";
$check_stmt = $koneksi->prepare($check_sql);
$check_stmt->bind_param("s", $xnim);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
$check_row = $check_result->fetch_assoc();

if ($check_row['count'] > 0) {
    $_SESSION['error'] = "NIM $xnim sudah terdaftar! Silakan gunakan NIM lain.";
    header("location:tambahDataMhs.php");
    exit;
}

// Validasi password
if (empty($xraw_password) || strlen($xraw_password) < 10) {
    $_SESSION['error'] = "Password minimal 10 karakter!";
    header("location:tambahDataMhs.php");
    exit;
}

// Hashing password
$hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);

// Insert data
$sql1 = "INSERT INTO mhs (nim,nama,tempatLahir,tanggalLahir,jmlSaudara,alamat,kota,jenisKelamin,statusKeluarga,hobi,email,pass) 
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
$stmt = $koneksi->prepare($sql1);
$stmt->bind_param("ssssssssssss", $xnim, $xnama, $xtempatLahir, $xtanggalLahir, $xjmlSaudara, $xalamat, $xkota, $xjk, $xstatusKeluarga, $xhobi, $xemail, $hashed_password);

if ($stmt->execute()) {
    $_SESSION['success'] = "Data mahasiswa berhasil disimpan!";
    header("location:tampilDataMhs.php");
} else {
    $_SESSION['error'] = "Gagal menyimpan data: " . $koneksi->error;
    header("location:tambahDataMhs.php");
}

$stmt->close();
$check_stmt->close();
$koneksi->close();
?>
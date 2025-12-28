<?php
session_start();
require 'koneksi.php';

$id = $_POST['id'];
$xnim = $_POST['nim'];
$xnama = $_POST['nama'];
$xtempatLahir = $_POST['tempatLahir'];
$xtanggalLahir = $_POST['tanggalLahir'];
$xjmlSaudara = $_POST['jumlahSaudara'];
$xalamat = $_POST['alamat'];
$xkota = $_POST['kota'];
$xjenisKelamin = $_POST['jenisKelamin'];
$xstatusKeluarga = $_POST['statusKeluarga'];
$xhobi = isset($_POST['hobi']) ? implode(',', $_POST['hobi']) : '';
$xemail = $_POST['email'];

if (empty($id)) {
    die("ERROR: ID tidak ditemukan");
}

// Cek apakah NIM sudah digunakan oleh mahasiswa lain
$check_sql = "SELECT COUNT(*) as count FROM mhs WHERE nim = ? AND id != ?";
$check_stmt = $koneksi->prepare($check_sql);
$check_stmt->bind_param("si", $xnim, $id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
$check_row = $check_result->fetch_assoc();

if ($check_row['count'] > 0) {
    $_SESSION['error'] = "NIM $xnim sudah digunakan oleh mahasiswa lain!";
    header("location:koreksiDataMhs.php?kode=$id");
    exit;
}

// Update data menggunakan prepared statement
$sql1 = "UPDATE mhs SET
    nim=?,
    nama=?,
    tempatLahir=?,
    tanggalLahir=?,
    jmlSaudara=?,
    alamat=?,
    kota=?,
    jenisKelamin=?,
    statusKeluarga=?,
    hobi=?,
    email=?
    WHERE id=?";

$stmt = $koneksi->prepare($sql1);
$stmt->bind_param("sssssssssssi", $xnim, $xnama, $xtempatLahir, $xtanggalLahir, $xjmlSaudara, $xalamat, $xkota, $xjenisKelamin, $xstatusKeluarga, $xhobi, $xemail, $id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Data mahasiswa berhasil diupdate!";
    header('location:tampilDataMhs.php');
} else {
    $_SESSION['error'] = "Gagal update data: " . $koneksi->error;
    header("location:koreksiDataMhs.php?kode=$id");
}

$stmt->close();
$check_stmt->close();
$koneksi->close();
?>
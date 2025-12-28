<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

require "koneksi.php";

$id = $_GET['id'] ?? '';

if (empty($id)) {
    die("ID tidak valid!");
}

// Gunakan prepared statement untuk keamanan
$stmt = $koneksi->prepare("DELETE FROM mhs WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("location:tampilDataMhs.php");
    exit;
} else {
    echo "Gagal menghapus: " . $koneksi->error;
}

$stmt->close();
$koneksi->close();
?>
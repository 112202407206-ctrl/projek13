<?php
require "koneksi.php";

header('Content-Type: application/json');

if (isset($_GET['nim'])) {
    $nim = mysqli_real_escape_string($koneksi, $_GET['nim']);
    
    // Query untuk cek apakah NIM sudah ada
    $sql = "SELECT COUNT(*) as count FROM mhs WHERE nim = '$nim'";
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($result);
    
    if ($row['count'] > 0) {
        echo json_encode(['exists' => true]);
    } else {
        echo json_encode(['exists' => false]);
    }
} else {
    echo json_encode(['exists' => false]);
}

mysqli_close($koneksi);
?>
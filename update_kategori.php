<?php
header('Content-Type: application/json');
include 'koneksi.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nama_kategori = isset($_POST['nama_kategori']) ? mysqli_real_escape_string($koneksi, trim($_POST['nama_kategori'])) : '';
$keterangan = isset($_POST['keterangan']) ? mysqli_real_escape_string($koneksi, trim($_POST['keterangan'])) : '';

if ($id <= 0 || $nama_kategori === '' || $keterangan === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Data kategori tidak lengkap"
    ]);
    exit;
}

$sql = "UPDATE kategori_artikel SET
            nama_kategori = '$nama_kategori',
            keterangan = '$keterangan'
        WHERE id = '$id'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode([
        "status" => "success",
        "message" => "Data kategori berhasil diupdate"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal update kategori: " . mysqli_error($koneksi)
    ]);
}
?>
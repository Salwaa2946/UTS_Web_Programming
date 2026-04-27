<?php
header('Content-Type: application/json');
include 'koneksi.php';

$nama_kategori = isset($_POST['nama_kategori']) ? mysqli_real_escape_string($koneksi, trim($_POST['nama_kategori'])) : '';
$keterangan = isset($_POST['keterangan']) ? mysqli_real_escape_string($koneksi, trim($_POST['keterangan'])) : '';

if ($nama_kategori === '' || $keterangan === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Nama kategori dan keterangan wajib diisi"
    ]);
    exit;
}

$sql = "INSERT INTO kategori_artikel (nama_kategori, keterangan)
        VALUES ('$nama_kategori', '$keterangan')";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode([
        "status" => "success",
        "message" => "Data kategori berhasil ditambahkan"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menambahkan kategori: " . mysqli_error($koneksi)
    ]);
}
?>
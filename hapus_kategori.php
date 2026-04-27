<?php
header('Content-Type: application/json');
include 'koneksi.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori_artikel WHERE id = '$id'");
$dataKategori = mysqli_fetch_assoc($queryKategori);

if (!$dataKategori) {
    echo json_encode([
        "status" => "error",
        "message" => "Data kategori tidak ditemukan"
    ]);
    exit;
}

$cekArtikel = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM artikel WHERE id_kategori = '$id'");
$dataArtikel = mysqli_fetch_assoc($cekArtikel);

if ($dataArtikel['total'] > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Kategori tidak bisa dihapus karena masih memiliki artikel"
    ]);
    exit;
}

$hapus = mysqli_query($koneksi, "DELETE FROM kategori_artikel WHERE id = '$id'");

if ($hapus) {
    echo json_encode([
        "status" => "success",
        "message" => "Data kategori berhasil dihapus"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menghapus kategori"
    ]);
}
?>
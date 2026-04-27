<?php
include 'koneksi.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$query = mysqli_query($koneksi, "SELECT * FROM penulis WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    if ($data['foto'] != 'default.png' && file_exists("uploads_penulis/" . $data['foto'])) {
        unlink("uploads_penulis/" . $data['foto']);
    }

    $hapus = mysqli_query($koneksi, "DELETE FROM penulis WHERE id='$id'");

    if ($hapus) {
        echo json_encode([
            "status" => "success",
            "message" => "Data penulis berhasil dihapus"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus data"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak ditemukan"
    ]);
}
?>
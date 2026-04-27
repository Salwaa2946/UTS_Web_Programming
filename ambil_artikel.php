<?php
include 'koneksi.php';

$sql = "SELECT 
            a.id,
            a.judul,
            a.isi,
            a.gambar,
            a.hari_tanggal,
            k.nama_kategori,
            CONCAT(p.nama_depan, ' ', p.nama_belakang) AS nama_penulis
        FROM artikel a
        JOIN kategori_artikel k ON a.id_kategori = k.id
        JOIN penulis p ON a.id_penulis = p.id
        ORDER BY a.id DESC";

$query = mysqli_query($koneksi, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
?>
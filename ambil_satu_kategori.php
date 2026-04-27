<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = mysqli_query($koneksi, "SELECT * FROM kategori_artikel WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

echo json_encode($data);
?>
<?php
header('Content-Type: application/json');
include 'koneksi.php';

$id = (int)$_POST['id'];

$q = mysqli_prepare($koneksi,"SELECT gambar FROM artikel WHERE id=?");
mysqli_stmt_bind_param($q,"i",$id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);
$data = mysqli_fetch_assoc($res);

if(!$data){
    echo json_encode(["status"=>"error","message"=>"Tidak ditemukan"]);
    exit;
}

$judul=$_POST['judul'];
$isi=$_POST['isi'];
$id_kategori=(int)$_POST['id_kategori'];
$id_penulis=(int)$_POST['id_penulis'];

$gambar=$data['gambar'];

/* VALIDASI FILE JIKA ADA */
if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){

    if ($_FILES['gambar']['size'] > 2*1024*1024){
        echo json_encode(["status"=>"error","message"=>"Max 2MB"]);
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($_FILES['gambar']['tmp_name']);

    $allowed = [
        'image/jpeg'=>'jpg',
        'image/png'=>'png',
        'image/webp'=>'webp'
    ];

    if (!isset($allowed[$mime])){
        echo json_encode(["status"=>"error","message"=>"Format tidak valid"]);
        exit;
    }

    $namaFile = time().'.'.$allowed[$mime];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads_artikel/".$namaFile);

    if(file_exists("uploads_artikel/".$gambar)){
        unlink("uploads_artikel/".$gambar);
    }

    $gambar = $namaFile;
}

/* UPDATE */
$stmt = mysqli_prepare($koneksi,
"UPDATE artikel SET judul=?,isi=?,id_penulis=?,id_kategori=?,gambar=? WHERE id=?");

mysqli_stmt_bind_param($stmt,"ssiisi",
$judul,$isi,$id_penulis,$id_kategori,$gambar,$id);

mysqli_stmt_execute($stmt);

echo json_encode(["status"=>"success","message"=>"Update berhasil"]);
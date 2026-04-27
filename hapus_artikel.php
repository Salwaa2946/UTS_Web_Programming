<?php
header('Content-Type: application/json');
include 'koneksi.php';

$id = (int)$_POST['id'];

$q = mysqli_prepare($koneksi,"SELECT gambar FROM artikel WHERE id=?");
mysqli_stmt_bind_param($q,"i",$id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);
$data = mysqli_fetch_assoc($res);

if($data){
    if(file_exists("uploads_artikel/".$data['gambar'])){
        unlink("uploads_artikel/".$data['gambar']);
    }

    $del = mysqli_prepare($koneksi,"DELETE FROM artikel WHERE id=?");
    mysqli_stmt_bind_param($del,"i",$id);
    mysqli_stmt_execute($del);

    echo json_encode(["status"=>"success","message"=>"Berhasil hapus"]);
}else{
    echo json_encode(["status"=>"error","message"=>"Tidak ditemukan"]);
}
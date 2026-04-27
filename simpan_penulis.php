<?php
header('Content-Type: application/json');
include 'koneksi.php';

$nama_depan = $_POST['nama_depan'] ?? '';
$nama_belakang = $_POST['nama_belakang'] ?? '';
$user_name = $_POST['user_name'] ?? '';
$password = $_POST['password'] ?? '';

if($nama_depan=='' || $user_name=='' || $password==''){
    echo json_encode(["status"=>"error","message"=>"Data wajib diisi"]);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);
$foto = "default.png";

/* VALIDASI FILE */
if(isset($_FILES['foto']) && $_FILES['foto']['error']==0){

    if($_FILES['foto']['size'] > 2*1024*1024){
        echo json_encode(["status"=>"error","message"=>"Max 2MB"]);
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['foto']['tmp_name']);

    $allowed = [
        'image/jpeg'=>'jpg',
        'image/png'=>'png',
        'image/webp'=>'webp'
    ];

    if(!isset($allowed[$mime])){
        echo json_encode(["status"=>"error","message"=>"Format tidak valid"]);
        exit;
    }

    $namaFile = time().'.'.$allowed[$mime];
    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads_penulis/".$namaFile);

    $foto = $namaFile;
}

/* PREPARED */
$stmt = mysqli_prepare($koneksi,
"INSERT INTO penulis(nama_depan,nama_belakang,user_name,password,foto)
VALUES (?,?,?,?,?)");

mysqli_stmt_bind_param($stmt,"sssss",
$nama_depan,$nama_belakang,$user_name,$passwordHash,$foto);

mysqli_stmt_execute($stmt);

echo json_encode(["status"=>"success"]);
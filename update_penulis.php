<?php
header('Content-Type: application/json');
include 'koneksi.php';

$id = (int)($_POST['id'] ?? 0);

$nama_depan = $_POST['nama_depan'] ?? '';
$nama_belakang = $_POST['nama_belakang'] ?? '';
$user_name = $_POST['user_name'] ?? '';
$password = $_POST['password'] ?? '';

/* AMBIL DATA LAMA */
$q = mysqli_prepare($koneksi,"SELECT foto,password FROM penulis WHERE id=?");
mysqli_stmt_bind_param($q,"i",$id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);
$data = mysqli_fetch_assoc($res);

if(!$data){
    echo json_encode(["status"=>"error","message"=>"Data tidak ditemukan"]);
    exit;
}

$foto = $data['foto'];
$passwordHash = $data['password'];

/* UPDATE PASSWORD JIKA DIISI */
if($password != ''){
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
}

/* VALIDASI FOTO BARU */
if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0){

    if($_FILES['foto']['size'] > 2*1024*1024){
        echo json_encode(["status"=>"error","message"=>"Ukuran foto maksimal 2MB"]);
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
        echo json_encode(["status"=>"error","message"=>"Format foto tidak valid"]);
        exit;
    }

    $namaFile = time().'.'.$allowed[$mime];
    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads_penulis/".$namaFile);

    /* HAPUS FOTO LAMA */
    if($foto != 'default.png' && file_exists("uploads_penulis/".$foto)){
        unlink("uploads_penulis/".$foto);
    }

    $foto = $namaFile;
}

/* UPDATE */
$stmt = mysqli_prepare($koneksi,
"UPDATE penulis SET nama_depan=?,nama_belakang=?,user_name=?,password=?,foto=? WHERE id=?");

mysqli_stmt_bind_param($stmt,"sssssi",
$nama_depan,$nama_belakang,$user_name,$passwordHash,$foto,$id);

mysqli_stmt_execute($stmt);

echo json_encode(["status"=>"success","message"=>"Data berhasil diupdate"]);
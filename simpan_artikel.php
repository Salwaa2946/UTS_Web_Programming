<?php
header('Content-Type: application/json');
include 'koneksi.php';

$judul = $_POST['judul'];
$isi = $_POST['isi'];
$id_penulis = (int)$_POST['id_penulis'];
$id_kategori = (int)$_POST['id_kategori'];

if(!isset($_FILES['gambar'])){
    echo json_encode(["status"=>"error","message"=>"Gambar wajib"]);
    exit;
}

/* VALIDASI */
if($_FILES['gambar']['size'] > 2*1024*1024){
    echo json_encode(["status"=>"error","message"=>"Max 2MB"]);
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($_FILES['gambar']['tmp_name']);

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
move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads_artikel/".$namaFile);

/* TANGGAL */
date_default_timezone_set('Asia/Jakarta');
$hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan=[1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];

$d=new DateTime();
$tanggal=$hari[$d->format('w')].", ".$d->format('j')." ".$bulan[(int)$d->format('n')]." ".$d->format('Y')." | ".$d->format('H:i');

/* PREPARED */
$stmt=mysqli_prepare($koneksi,
"INSERT INTO artikel(judul,isi,id_penulis,id_kategori,gambar,hari_tanggal)
VALUES (?,?,?,?,?,?)");

mysqli_stmt_bind_param($stmt,"ssiiss",
$judul,$isi,$id_penulis,$id_kategori,$namaFile,$tanggal);

mysqli_stmt_execute($stmt);

echo json_encode(["status"=>"success"]);
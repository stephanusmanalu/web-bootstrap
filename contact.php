<?php
header('Content-Type: application/json');
include "koneksi.php";

$nama = mysqli_real_escape_string($koneksi, $_POST['nama'] ?? '');
$email = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
$pesan = mysqli_real_escape_string($koneksi, $_POST['pesan'] ?? '');

if($nama && $email && $pesan){
    $query = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    if(mysqli_query($koneksi, $query)){
        echo json_encode(['success'=>true,'message'=>'Pesan berhasil dikirim!']);
    } else {
        echo json_encode(['success'=>false,'message'=>'Gagal menyimpan pesan ke database.']);
    }
} else {
    echo json_encode(['success'=>false,'message'=>'Semua field wajib diisi.']);
}
?>

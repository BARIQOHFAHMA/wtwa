<?php
include 'koneksi.php';
$id = $_POST['id'];
$nama = $_POST['nama'];
$tanggal = $_POST['tanggal'];
$gender = $_POST['gender'];
$berat_badan = $_POST['berat_badan']; 
$tinggi_badan = $_POST['tinggi_badan'];
$kategori = $_POST['kategori'];

$query = "UPDATE data_peserta SET nama='$nama', tanggal_lahir='$tanggal', jenis_kelamin='$gender', berat_badan=$berat_badan, tinggi_badan=$tinggi_badan, kategori='$kategori' WHERE id=$id";
$hasil = mysqli_query($conn, $query);
if ($hasil) {
    echo "<script>alert('Update Data Berhasil!'); window.location='data_peserta.php';</script>";
} else {
    echo "<script>alert('Update Data Gagal!'); window.location='update.php?id=$id';</script>";
}
?>
<?php
include ('koneksi.php');
//get value from form update
$id = $_GET['id'];

//query for delete data in database
$query = "DELETE FROM data_peserta WHERE id = '$id' ";
$hasil = mysqli_query($conn, $query);
//see the result
if ($hasil) {
    include('data_peserta.php');
    echo "<script>alert('Delete data berhasil!');window.location='data_peserta.php';</script>";
}
?>
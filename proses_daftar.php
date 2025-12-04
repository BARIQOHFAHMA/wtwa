<?php
session_start();
include('koneksi.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai dari form
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['gender']);
    $berat_badan = mysqli_real_escape_string($conn, $_POST['beratBadan']);
    $tinggi_badan = mysqli_real_escape_string($conn, $_POST['tinggiBadan']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    // Handle upload foto
    if($_FILES['foto']['error'] === 4) {
        echo "<script>alert('Pilih foto terlebih dahulu!'); window.history.back();</script>";
        exit;
    } else {
        $fileName = $_FILES['foto']['name'];
        $fileSize = $_FILES['foto']['size'];
        $tmpName = $_FILES['foto']['tmp_name'];

        $validImageExtensions = ['jpg', 'jpeg', 'png'];
        $imageExtension = explode('.', $fileName);
        $imageExtension = strtolower(end($imageExtension));
        
        if(!in_array($imageExtension, $validImageExtensions)) {
            echo "<script>alert('Format gambar tidak valid! Gunakan JPG, JPEG, atau PNG'); window.history.back();</script>";
            exit;
        } else if($fileSize > 2000000) { // 2MB
            echo "<script>alert('Ukuran gambar terlalu besar! Maksimal 2MB'); window.history.back();</script>";
            exit;
        } else {
            // Buat folder berkas jika belum ada
            if (!file_exists('berkas')) {
                mkdir('berkas', 0777, true);
            }
            
            // Generate nama file unik
            $newImageName = uniqid();
            $newImageName .= '.' . $imageExtension;
            $filePath = 'berkas/' . $newImageName;

            // Upload file
            if(move_uploaded_file($tmpName, $filePath)) {
                // Simpan ke session (opsional)
                $_SESSION['nama'] = $nama;
                $_SESSION['tanggal_lahir'] = $tanggal_lahir;
                $_SESSION['jenis_kelamin'] = $jenis_kelamin;
                $_SESSION['berat_badan'] = $berat_badan;
                $_SESSION['tinggi_badan'] = $tinggi_badan;
                $_SESSION['kategori'] = $kategori;

                // Query insert menggunakan prepared statement
                $stmt = $conn->prepare("INSERT INTO data_peserta (nama, tanggal_lahir, jenis_kelamin, berat_badan, tinggi_badan, kategori, foto, filepath) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssss", $nama, $tanggal_lahir, $jenis_kelamin, $berat_badan, $tinggi_badan, $kategori, $newImageName, $filePath);
                $hasil = $stmt->execute();

                // Lihat hasil
                if ($hasil) {
                    echo "<script>
                    alert('Pendaftaran berhasil! Foto berhasil diupload');
                    window.location='data_peserta.php';
                    </script>";
                } else {
                    echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
                }

                // Tutup statement
                $stmt->close();
            } else {
                echo "<script>alert('Gagal mengupload foto!'); window.history.back();</script>";
            }
        }
    }
    
    // Tutup koneksi
    mysqli_close($conn);
}
?>
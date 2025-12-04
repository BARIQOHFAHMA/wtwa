<?php
require 'koneksi.php';
if(isset($_POST["submit"])){
    $nama = $_POST['nama'];
    if($_FILES['foto']['error'] === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        exit;
    } else {
        $fileName = $_FILES['foto']['name'];
        $fileSize = $_FILES['foto']['size'];
        $tmpName = $_FILES['foto']['tmp_name'];

        $validImageExtensions = ['jpg', 'jpeg', 'png'];
        $imageExtension = explode('.', $fileName);
        $imageExtension = strtolower(end($imageExtension));
        if(!in_array($imageExtension, $validImageExtensions)) {
                echo "<script>alert('Format gambar tidak valid!');</script>";
                exit;
            } else if($fileSize > 100000) {
                echo "<script>alert('Ukuran gambar terlalu besar!'); window.location='save.php'</script>";
                exit;
            } else {
                $newImageName = uniqid();
                $newImageName .= '.' . $imageExtension;

                move_uploaded_file($tmpName, 'berkas/' . $newImageName);

                $query = "INSERT INTO data_peserta (nama, foto) VALUES ('$nama', '$newImageName')";
                mysqli_query($conn, $query);
                echo "<script>
                alert('Gambar berhasil diupload!');
                document.location.href = 'data_peserta.php';
                </script>";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Image</title>
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

form {
    background: #ffffff;
    padding: 40px 50px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 500px;
    width: 100%;
}

label {
    display: block;
    color: #333;
    font-weight: 600;
    margin-bottom: 10px;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

input[type="text"],
input[type="file"] {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 15px;
    font-family: inherit;
    transition: all 0.3s ease;
    background: #f8f9fa;
    color: #333;
}

input[type="text"]:focus {
    outline: none;
    border-color: #667eea;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

input[type="file"] {
    cursor: pointer;
    padding: 12px 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

input[type="file"]:hover {
    border-color: #667eea;
    background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
}

input[type="file"]::file-selector-button {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    margin-right: 15px;
    transition: all 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

br {
    display: block;
    content: "";
    margin-bottom: 15px;
}

button[type="submit"] {
    width: 100%;
    padding: 16px 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

button[type="submit"]:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.6);
}

button[type="submit"]:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

/* Input validation styles */
input:required:invalid {
    border-color: #e74c3c;
}

input:required:valid {
    border-color: #2ecc71;
}

/* Responsive */
@media (max-width: 576px) {
    form {
        padding: 30px 25px;
    }
    
    label {
        font-size: 14px;
    }
    
    input[type="text"],
    input[type="file"] {
        padding: 12px 15px;
        font-size: 14px;
    }
    
    button[type="submit"] {
        padding: 14px 25px;
        font-size: 15px;
    }
}

/* Animasi loading untuk button saat submit */
button[type="submit"]:disabled {
    background: #95a5a6;
    cursor: not-allowed;
    box-shadow: none;
    transform: none;
}

/* Hover effect untuk seluruh form */
form:hover {
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
    transform: translateY(-5px);
    transition: all 0.3s ease;
}
    </style>
</head>
<body>
    <form method="post" autocomplete="off" enctype="multipart/form-data">
        <label for="foto">Upload berkas:</label>
        <input type="file" name="foto" id="foto" accept=".jpg, .jpeg, .png" required><br><br>
        <button type="submit" name="submit">Upload</button>
    </form>
    <br>
</body>
</html>
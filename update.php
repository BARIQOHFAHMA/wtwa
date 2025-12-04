<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM data_peserta WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data</title>
    <style>
         * {
     margin: 0;
     padding: 0;
     box-sizing: border-box;
 }

 body {
     font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
     background: linear-gradient(135deg, #2a2a2a 0%, #4a4a4a 50%, #1a1a1a 100%);
     min-height: 100vh;
     display: flex;
     justify-content: center;
     align-items: center;
     padding: 20px;
 }

 .container {
     background-color: #ffffff;
     border-radius: 15px;
     box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
     max-width: 600px;
     width: 100%;
     overflow: hidden;
 }

 .header {
     background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
     padding: 30px;
     text-align: center;
     color: white;
 }

 .logo {
     object-fit: cover;
     margin: 0 auto 5px;
     display: flex;
     align-items: center;
     justify-content: center;
     font-size: 14px;
     font-weight: bold;
     color: #1a1a1a;
 }

 .header h1 {
     font-size: 24px;
     margin-bottom: 5px;
 }

 .header p {
     font-size: 14px;
     color: #cccccc;
 }

 .form-content {
     padding: 40px;
 }

 .form-group {
     margin-bottom: 25px;
 }

 label {
     display: block;
     margin-bottom: 8px;
     color: #1a1a1a;
     font-weight: 600;
     font-size: 15px;
 }

 .required {
     color: #e74c3c;
     margin-left: 3px;
 }

 input[type="text"],
 input[type="date"],
 input[type="number"] {
     width: 100%;
     padding: 12px 15px;
     border: 2px solid #e0e0e0;
     border-radius: 8px;
     font-size: 15px;
     transition: all 0.3s;
     background-color: #ffffff;
     color: #1a1a1a;
 }

 input[type="text"]:focus,
 input[type="date"]:focus,
 input[type="number"]:focus {
     outline: none;
     border-color: #4a4a4a;
     box-shadow: 0 0 0 3px rgba(74, 74, 74, 0.1);
 }

 input[type="text"]::placeholder {
     color: #999999;
 }

 /* Radio Button Styling */
 .radio-group {
     display: flex;
     gap: 30px;
     margin-top: 10px;
 }

 .radio-option {
     display: flex;
     align-items: center;
     cursor: pointer;
     position: relative;
 }

 input[type="radio"] {
     appearance: none;
     width: 22px;
     height: 22px;
     border: 2px solid #e0e0e0;
     border-radius: 50%;
     margin-right: 10px;
     cursor: pointer;
     transition: all 0.3s;
     position: relative;
 }

 input[type="radio"]:hover {
     border-color: #4a4a4a;
 }

 input[type="radio"]:checked {
     border-color: #1a1a1a;
     background-color: #1a1a1a;
 }

 input[type="radio"]:checked::after {
     content: '';
     position: absolute;
     top: 50%;
     left: 50%;
     transform: translate(-50%, -50%);
     width: 10px;
     height: 10px;
     border-radius: 50%;
     background-color: white;
 }

 .radio-label {
     font-size: 15px;
     color: #1a1a1a;
     cursor: pointer;
     user-select: none;
 }

 /* Submit Button */
 .submit-btn {
     width: 100%;
     padding: 15px;
     background: linear-gradient(135deg, #5F9EA0 0%, #4A7A7C 100%);
     color: white;
     border: none;
     border-radius: 8px;
     font-size: 16px;
     font-weight: 600;
     cursor: pointer;
     transition: all 0.3s;
     text-transform: uppercase;
     letter-spacing: 1px;
     margin-top: 10px;
 }

 .submit-btn:hover {
     background: linear-gradient(135deg, #4A7A7C 0%, #3A6A6C 100%);
     transform: translateY(-2px);
     box-shadow: 0 5px 15px rgba(95, 158, 160, 0.4);
 }

 .submit-btn:active {
     transform: translateY(0);
 }

 /* Error Message */
 .error-message {
     color: #e74c3c;
     font-size: 13px;
     margin-top: 5px;
     display: none;
 }

 .form-group.error input {
     border-color: #e74c3c;
 }

 .form-group.error .error-message {
     display: block;
 }

 /* Responsive */
 @media (max-width: 768px) {
     .form-content {
         padding: 25px;
     }

     .header {
         padding: 25px;
     }

     .header h1 {
         font-size: 20px;
     }

     .radio-group {
         flex-direction: column;
         gap: 15px;
     }
 }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo"><img src="tkdpens.webp" width="150px" height="150px"></div>
            <h1>Taekwondo PENS</h1>
            <p>Form Update Data</p>
        </div>

        <div class="form-content">
            <form id="UpdateForm" action="prosesupdate.php" method="post">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                <div class="form-group">
                    <label for="nama">Nama Lengkap:<span class="required">*</span></label>
                    <input type="text" id="nama" name="nama" value="<?php echo $data['nama'] ?>" required>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Lahir:<span class="required">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" value="<?php echo $data['tanggal_lahir'] ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin:<span class="required">*</span></label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="laki" name="gender" value="<?php echo $data['jenis_kelamin'] ?>"
                                required>
                            <label for="laki" class="radio-label">Laki-laki</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="perempuan" name="gender"
                                value="<?php echo $data['jenis_kelamin'] ?>" required>
                            <label for="perempuan" class="radio-label">Perempuan</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="beratBadan">Berat Badan:<span class="required">*</span></label>
                    <input type="number" id="beratBadan" name="berat_badan" value="<?php echo $data['berat_badan'] ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="tinggiBadan">Tinggi Badan:<span class="required">*</span></label>
                    <input type="number" id="tinggiBadan" name="tinggi_badan"
                        value="<?php echo $data['tinggi_badan'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Kategori:<span class="required">*</span></label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="kyorugi" name="kategori" value="<?php echo $data['kategori'] ?>"
                                required>
                            <label for="kyorugi" class="radio-label">Kyorugi</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="poomsae" name="kategori"
                                value="<?php echo $data['kategori'] ?>" required>
                            <label for="poomsae" class="radio-label">Poomsae</label>
                        </div>
                    </div>
                </div>
                <button class="submit-btn" type="submit">Update</button>
            </form>
        </div>
    </div>
</body>

</html>
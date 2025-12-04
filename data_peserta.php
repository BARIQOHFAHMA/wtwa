<?php
include 'koneksi.php';
include 'header.html';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta Lomba Taekwondo PENS</title>
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }

        /* Container untuk tabel */
        .table-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Judul Section */
        h2 {
            color: #ffffff;
            font-size: 32px;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            letter-spacing: 1px;
        }

        /* Wrapper tabel dengan shadow */
        .table-wrapper {
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            overflow-x: auto;
        }

        /* Tabel utama */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        /* Header tabel */
        thead {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        }

        thead th {
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 3px solid #1a1a1a;
            white-space: nowrap;
        }

        thead th:first-child {
            padding-left: 25px;
        }

        thead th:last-child {
            padding-right: 25px;
        }

        /* Body tabel */
        tbody tr {
            background: #ffffff;
            transition: all 0.3s ease;
            border-bottom: 1px solid #e0e0e0;
        }

        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        tbody tr:hover {
            background: #e8e8e8;
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        tbody td {
            padding: 18px 15px;
            color: #333333;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody td:first-child {
            padding-left: 25px;
        }

        tbody td:last-child {
            padding-right: 25px;
        }

        /* Kolom ID */
        tbody td:first-child {
            font-weight: 700;
            color: #2c3e50;
            font-size: 16px;
        }

        /* Foto peserta */
        .foto-peserta {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #2c3e50;
            transition: all 0.4s ease;
            cursor: pointer;
            display: block;
            margin: 0 auto;
        }

        .foto-peserta:hover {
            transform: scale(1.5);
            border-color: #555;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            z-index: 100;
            position: relative;
        }

        .no-photo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #ffffff;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            margin: 0 auto;
            border: 3px solid #7f8c8d;
        }

        /* Kolom Nama */
        tbody td:nth-child(3) {
            font-weight: 600;
            color: #1a1a1a;
        }

        /* Kolom Berat & Tinggi Badan */
        tbody td:nth-child(6),
        tbody td:nth-child(7) {
            font-weight: 600;
            color: #16a085;
            text-align: center;
        }

        /* Badge Kategori */
        .badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .badge-poomsae {
            background: linear-gradient(135deg, #1d16ebff 0%, #1d16ebff 100%);
            color: #ffffff;
        }

        .badge-kyorugi {
            background: linear-gradient(135deg, #25d7b4ff 0%, #25d7b4ff 100%);
            color: #ffffff;
        }

        /* Buttons Action */
        .btn {
            padding: 10px 18px;
            margin: 0 4px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-delete {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3);
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.5);
        }

        .btn-update {
            background: linear-gradient(135deg, #33f46aff 0%, #33f46aff 100%);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(52, 152, 219, 0.3);
        }

        .btn-update:hover {
            background: linear-gradient(135deg, #33f46aff 0%, #33f46aff 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.5);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Action Column */
        tbody td:last-child {
            white-space: nowrap;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .empty-state-text {
            font-size: 18px;
            color: #666;
        }

        /* Responsive */
        @media (max-width: 768px) {
            h2 {
                font-size: 24px;
                margin-bottom: 20px;
                margin-top: 10px;
            }

            .table-wrapper {
                border-radius: 10px;
            }

            thead th {
                padding: 15px 10px;
                font-size: 12px;
            }

            tbody td {
                padding: 12px 10px;
                font-size: 13px;
            }

            thead th:first-child,
            tbody td:first-child {
                padding-left: 15px;
            }

            thead th:last-child,
            tbody td:last-child {
                padding-right: 15px;
            }

            .foto-peserta {
                width: 50px;
                height: 50px;
            }

            .no-photo {
                width: 50px;
                height: 50px;
                font-size: 9px;
            }

            .btn {
                padding: 8px 14px;
                font-size: 11px;
                margin: 2px;
            }

            .badge {
                padding: 6px 12px;
                font-size: 11px;
            }
        }

        /* Scrollbar untuk tabel */
        .table-wrapper::-webkit-scrollbar {
            height: 10px;
        }

        .table-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 0 0 15px 15px;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            border-radius: 10px;
        }

        .table-wrapper::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
        }

        /* Loading Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        tbody tr {
            animation: fadeIn 0.5s ease;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }

            .table-container {
                box-shadow: none;
            }

            .btn {
                display: none;
            }

            thead {
                background: #2c3e50 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="table-container">
        <h2>Data Peserta Lomba Taekwondo PENS</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama Lengkap</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Berat Badan</th>
                        <th>Tinggi Badan</th>
                        <th>Kategori</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM data_peserta ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($query)):
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <?php if (!empty($row['filepath']) && file_exists($row['filepath'])): ?>
                                    <img src="<?= $row['filepath'] ?>" alt="Foto Peserta" class="foto-peserta">
                                <?php else: ?>
                                    <div class="no-photo">No Photo</div>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['tanggal_lahir'] ?></td>
                            <td><?= $row['jenis_kelamin'] ?></td>
                            <td><?= $row['berat_badan'] ?> kg</td>
                            <td><?= $row['tinggi_badan'] ?> cm</td>
                            <td>
                                <span class="badge badge-<?= strtolower($row['kategori']) ?>">
                                    <?= $row['kategori'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="delete_data.php?id=<?= $row['id'] ?>" class="btn btn-delete"
                                    onclick="return confirm('Yakin hapus data ini?')">Delete</a>
                                <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-update">Update</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
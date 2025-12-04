<?php
session_start();
include 'koneksi.php';
include 'header.html';
include 'footer.html';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #1a1a1a;
        }

        /* Main Content */
        main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 40px;
        }

        .welcome-section {
            margin-bottom: 50px;
        }

        .welcome-text {
            font-size: 18px;
            color: #666666;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .user-name {
            font-size: 36px;
            font-weight: bold;
            color: #1a1a1a;
        }

        /* Applications Section */
        .applications-section {
            margin-top: 60px;
        }

        .section-title {
            font-size: 20px;
            color: #666666;
            margin-bottom: 30px;
            font-weight: 500;
        }

        .app-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .app-card {
            background-color: #ffffff;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 30px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .app-card:hover {
            border-color: #1a1a1a;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        .app-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .app-icon.verval {
            background-color: #1a1a1a;
            color: white;
        }

        .app-icon.pendaftaran {
            background-color: #4a4a4a;
            color: white;
        }

        .app-icon.utbk {
            background-color: #666666;
            color: white;
        }

        .app-icon.evaluasi {
            background-color: #2a2a2a;
            color: white;
        }

        .app-info {
            flex: 1;
        }

        .app-title {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .app-description {
            font-size: 14px;
            color: #666666;
            line-height: 1.5;
        }

        /* Footer */
        footer {
            background-color: #ffffff;
            border-top: 2px solid #e0e0e0;
            padding: 25px 40px;
            text-align: left;
            color: #666666;
            font-size: 14px;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }

        /* Floating Globe Button */
        .globe-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #1a1a1a 0%, #4a4a4a 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            transition: transform 0.3s;
        }

        .globe-btn:hover {
            transform: scale(1.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 20px;
            }

            .header-right {
                width: 100%;
                justify-content: space-around;
            }

            main {
                padding: 40px 20px 80px;
            }

            .user-name {
                font-size: 28px;
            }

            .app-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main>
        <div class="welcome-section">
            <p class="welcome-text"></p>
            <h1 class="user-name"></h1>
        </div>

        <div class="applications-section">
            <h2 class="section-title">Pilih salah satu menu</h2>
            <div class="app-grid">
                <!-- VERVAL Card -->
                <a href="data_peserta.php" class="app-card">
                    <div class="app-icon verval">✓</div>
                    <div class="app-info">
                        <h3 class="app-title">VERVAL</h3>
                        <p class="app-description">Data peserta</p>
                    </div>
                </a>

                <!-- Pendaftaran Lomba Card -->
                <a href="daftar_lomba.php" class="app-card">
                    <div class="app-icon utbk">🥇</div>
                    <div class="app-info">
                        <h3 class="app-title">Pendaftaran Lomba</h3>
                        <p class="app-description">Kejuaraan Jatim Open 2025</p>
                    </div>
                </a>

                <a href="profil.php" class="app-card">
                    <div class="app-icon utbk">🏆</div>
                    <div class="app-info">
                        <h3 class="app-title">Profil</h3>
                        <p class="app-description">Profil UKM Taekwondo PENS</p>
                    </div>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
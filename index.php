<?php
// index.php – Dashboard utama sebagai pintu masuk aplikasi
require_once __DIR__ . '/db.php';

// Ambil statistik sederhana untuk ditampilkan di dashboard
$totalSessions = $pdo->query('SELECT COUNT(*) FROM sessions')->fetchColumn();
$totalAttendance = $pdo->query('SELECT COUNT(*) FROM attendance')->fetchColumn();
$attendanceToday = $pdo->query("SELECT COUNT(*) FROM attendance WHERE substr(scanned_at, 1, 10) = '" . date('Y-m-d') . "'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Absensi QR</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .menu-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-5px);
            border-color: var(--accent);
        }

        .icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .stats-container {
            display: flex;
            justify-content: space-around;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 style="margin-bottom: 10px;">🚀 QR Attendance</h1>
        <p style="text-align: center; color: rgba(255,255,255,0.5); margin-bottom: 30px;">Sistem Absensi Mahasiswa
            Berbasis QR Code</p>

        <div class="dashboard-grid">
            <a href="admin.php" class="menu-card">
                <div class="icon">👨‍🏫</div>
                <h3>Menu Dosen</h3>
                <p style="font-size: 0.8rem; margin-top: 10px; opacity: 0.7;">Buat sesi kuliah, generate QR, & rekap
                    absensi.</p>
            </a>

            <a href="scan.php" class="menu-card">
                <div class="icon">📱</div>
                <h3>Menu Mahasiswa</h3>
                <p style="font-size: 0.8rem; margin-top: 10px; opacity: 0.7;">Scan QR Code atau input token untuk absen.
                </p>
            </a>
        </div>

        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-value"><?php echo $totalSessions; ?></span>
                <span class="stat-label">Total Sesi</span>
            </div>
            <div class="stat-item">
                <span class="stat-value"><?php echo $attendanceToday; ?></span>
                <span class="stat-label">Absen Hari Ini</span>
            </div>
            <div class="stat-item">
                <span class="stat-value"><?php echo $totalAttendance; ?></span>
                <span class="stat-label">Total Absen</span>
            </div>
        </div>

        <p style="text-align: center; margin-top: 40px; font-size: 0.8rem; color: rgba(255,255,255,0.3);">
            &copy; <?php echo date('Y'); ?> QR Attendance Project - Teknik Informatika
        </p>
    </div>
</body>

</html>
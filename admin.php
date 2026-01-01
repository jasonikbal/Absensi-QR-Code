<?php
// admin.php – Lecturer UI to create a session and generate QR code
session_start();
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = trim($_POST['course_name'] ?? '');
    $lecturer = trim($_POST['lecturer_name'] ?? '');
    if ($course !== '') {
        // Generate a random token (8 hex chars)
        $token = bin2hex(random_bytes(4));
        $createdAt = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare('INSERT INTO sessions (course_name, token, created_at) VALUES (:course, :token, :created)');
        $stmt->execute([':course' => $course, ':token' => $token, ':created' => $createdAt]);
        $newSessionId = $pdo->lastInsertId();
    }
}

// Fetch all sessions for listing
$sessions = $pdo->query('SELECT * FROM sessions ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

// Fetch all attendance records for listing
$attendanceList = $pdo->query('
    SELECT a.*, s.course_name 
    FROM attendance a 
    JOIN sessions s ON a.session_id = s.id 
    ORDER BY a.scanned_at DESC
')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>QR Attendance – Create Session</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="index.php" style="color: var(--accent); text-decoration: none; font-size: 0.9rem;">&larr; Dashboard</a>
            <a href="logout.php" style="color: var(--error); text-decoration: none; font-size: 0.9rem; border: 1px solid var(--error); padding: 5px 10px; border-radius: 5px;">Logout Keluar</a>
        </div>
        <h1>📋 Buat Sesi Absensi</h1>
        <form method="POST" class="session-form">
            <label for="course_name">Nama Mata Kuliah</label>
            <input type="text" id="course_name" name="course_name" required
                placeholder="Contoh: Algoritma & Struktur Data">
            <label for="lecturer_name">Nama Dosen (opsional)</label>
            <input type="text" id="lecturer_name" name="lecturer_name" placeholder="Contoh: Budi Santoso">
            <button type="submit" class="btn-primary">Buat Sesi &amp; QR Code</button>
        </form>

        <?php if (isset($newSessionId)): ?>
            <div class="qr-section">
                <h2>QR Code untuk Sesi "<?php echo htmlspecialchars($course); ?>"</h2>
                <?php
                // Mendapatkan URL dasar (protokol + host + folder)
                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                $host = $_SERVER['HTTP_HOST'];
                $currentDir = dirname($_SERVER['REQUEST_URI']);

                // URL Lengkap menuju scan.php dengan parameter token
                // Contoh: http://192.168.1.5/Absensi%20QR%20Code/scan.php?token=abc12345
                $fullScanUrl = $protocol . $host . $currentDir . "/scan.php?token=" . $token;

                // Menggunakan QRServer API dengan data berupa URL lengkap
                $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($fullScanUrl);
                ?>
                <img src="<?php echo $qrUrl; ?>" alt="QR Code" class="qr-image" />
                <p>Token: <code><?php echo $token; ?></code></p>

                <div
                    style="margin-top: 15px; background: rgba(0,0,0,0.2); padding: 10px; border-radius: 8px; font-size: 0.85rem;">
                    <p style="color: rgba(255,255,255,0.6); margin-bottom: 5px;">Link Absensi (Bisa dicopy/scan Google
                        Lens):</p>
                    <a href="<?php echo $fullScanUrl; ?>"
                        style="color: var(--accent); word-break: break-all;"><?php echo $fullScanUrl; ?></a>
                </div>
            </div>
        <?php endif; ?>

        <h2>Daftar Sesi yang Sudah Dibuat</h2>
        <table class="session-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Mata Kuliah</th>
                    <th>Token</th>
                    <th>Dibuat Pada</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $s): ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><?php echo htmlspecialchars($s['course_name']); ?></td>
                        <td><code><?php echo $s['token']; ?></code></td>
                        <td><?php echo $s['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2 style="margin-top: 3rem;">📊 Daftar Nama yang Sudah Absensi</h2>
        <table class="session-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Nama Mahasiswa</th>
                    <th>Mata Kuliah</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($attendanceList) > 0): ?>
                    <?php foreach ($attendanceList as $a): ?>
                        <tr>
                            <td><?php echo date('H:i:s', strtotime($a['scanned_at'])); ?></td>
                            <td style="font-weight: 600; color: var(--success);">
                                <?php echo htmlspecialchars($a['student_name']); ?></td>
                            <td><?php echo htmlspecialchars($a['course_name']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: rgba(255,255,255,0.3);">Belum ada mahasiswa yang
                            absen.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>
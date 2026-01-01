<?php
// record.php – menerima token QR dan nama mahasiswa, lalu menyimpan ke DB
require_once __DIR__ . '/db.php';

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// Ambil data POST
$token = trim($_POST['token'] ?? '');
$studentName = trim($_POST['student_name'] ?? '');

if ($token === '' || $studentName === '') {
    echo json_encode(['status' => 'error', 'message' => 'Token atau nama mahasiswa kosong']);
    exit;
}

// Cari sesi yang cocok
$stmt = $pdo->prepare('SELECT * FROM sessions WHERE token = :token LIMIT 1');
$stmt->execute([':token' => $token]);
$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    echo json_encode(['status' => 'error', 'message' => 'Token tidak dikenali']);
    exit;
}

// Validasi tanggal: token hanya berlaku pada hari yang sama
$createdDate = substr($session['created_at'], 0, 10);   // YYYY‑MM‑DD
$today = date('Y-m-d');
if ($createdDate !== $today) {
    echo json_encode(['status' => 'error', 'message' => 'Token sudah kadaluarsa (hanya berlaku hari ini)']);
    exit;
}

// Simpan kehadiran
$insert = $pdo->prepare('INSERT INTO attendance (session_id, student_name, scanned_at)
                         VALUES (:sid, :name, :now)');
$insert->execute([
    ':sid' => $session['id'],
    ':name' => $studentName,
    ':now' => date('Y-m-d H:i:s')
]);

echo json_encode(['status' => 'ok', 'message' => 'Kehadiran berhasil dicatat']);
?>
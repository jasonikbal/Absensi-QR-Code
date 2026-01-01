<?php
// db.php – SQLite connection and initialization
$DB_FILE = __DIR__ . '/attendance.db';
try {
    $pdo = new PDO('sqlite:' . $DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Create tables if they don't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS sessions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        course_name TEXT NOT NULL,
        token TEXT NOT NULL UNIQUE,
        created_at TEXT NOT NULL
    );");
    $pdo->exec("CREATE TABLE IF NOT EXISTS attendance (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        session_id INTEGER NOT NULL,
        student_name TEXT NOT NULL,
        scanned_at TEXT NOT NULL,
        FOREIGN KEY(session_id) REFERENCES sessions(id)
    );");
} catch (Exception $e) {
    die('Database error: ' . $e->getMessage());
}
?>

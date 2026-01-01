<?php
// scan.php – Mahasiswa UI untuk scan QR Code dan mengirim kehadiran
require_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>QR Attendance – Scan</title>
    <link rel="stylesheet" href="style.css">
    <!-- html5-qrcode CDN -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/minified/html5-qrcode.min.js"></script>
</head>

<body>
    <div class="container">
        <h1>📱 Absensi QR Code</h1>

        <div id="reader-container">
            <!-- Camera View -->
            <div id="qr-reader" style="width:100%; border:0; background:rgba(255,255,255,0.02); border-radius:12px; overflow:hidden;"></div>
            
            <div id="camera-controls" style="text-align: center; margin-top: 10px;">
                <button id="toggle-camera" class="btn-primary" style="width: auto; padding: 8px 20px; background: #555; font-size: 0.8rem; cursor: pointer;">Matikan Kamera</button>
            </div>

            <!-- Manual Upload Option -->
            <div class="manual-upload" style="margin-top: 20px; text-align: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                <p style="margin-bottom: 15px; font-size: 0.9rem; color: rgba(255,255,255,0.5);">Opsi 1: Upload Screenshot QR</p>
                <label for="qr-input-file" class="btn-primary" style="display: inline-block; width: auto; padding: 12px 24px; font-size: 1rem; cursor: pointer; background: var(--success); margin-bottom: 20px;">
                    Pilih Gambar dari Galeri
                </label>
                <input type="file" id="qr-input-file" accept="image/*" style="display:none;">

                <div style="margin-top: 10px; padding: 15px; background: rgba(0,0,0,0.2); border-radius: 12px;">
                    <p style="margin-bottom: 10px; font-size: 0.9rem; color: rgba(255,255,255,0.5);">Opsi 2: Input Token Manual (Paling Aman)</p>
                    <div style="display: flex; gap: 8px; justify-content: center;">
                        <input type="text" id="manual-token" placeholder="Masukkan 8 kode token..." style="margin-top: 0; width: 65%; padding: 10px; height: 45px;">
                        <button id="btn-manual" class="btn-primary" style="margin-top: 0; width: 30%; padding: 0; height: 45px;">Kirim</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="result" class="result"></div>
    </div>

    <script>
        const qrResult = document.getElementById('result');
        const fileInput = document.getElementById('qr-input-file');
        const toggleCamBtn = document.getElementById('toggle-camera');
        const manualTokenInput = document.getElementById('manual-token');
        const btnManual = document.getElementById('btn-manual');
        
        let isCameraRunning = false;

        // --- 1. OTOMATIS: Cek jika ada token di URL (Hasil scan Google Lens) ---
        const urlParams = new URLSearchParams(window.location.search);
        const tokenFromUrl = urlParams.get('token');
        if (tokenFromUrl) handleAttendance(tokenFromUrl);

        // --- 2. MANUAL: Tombol Kirim Token ---
        btnManual.addEventListener('click', () => {
            const token = manualTokenInput.value.trim();
            if (token) handleAttendance(token);
            else alert('Tolong masukkan kode tokennya dulu!');
        });

        // Fungsi utama untuk memproses kehadiran
        function handleAttendance(token) {
            if (!token) return;
            
            const name = prompt('Masukkan Nama Anda (NIM - Nama Lengkap):');
            if (name === null) return; 
            
            if (name.trim() === '') {
                qrResult.innerHTML = '<p class="error">❌ Nama tidak boleh kosong!</p>';
                return;
            }

            qrResult.innerHTML = '<p style="color: var(--accent);">⏳ Sedang mencatat kehadiran...</p>';

            fetch('record.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `token=${encodeURIComponent(token)}&student_name=${encodeURIComponent(name)}`
            })
            .then(r => r.json())
                .then(data => {
                    if (data.status === 'ok') {
                        qrResult.innerHTML = `<div class="success" style="padding: 15px; border-radius: 8px;"><h3 style="margin-bottom: 5px;">✅ Selesai!</h3><p>${data.message}</p></div>`;
                        window.history.replaceState({}, document.title, window.location.pathname);
                        setTimeout(() => { window.location.reload(); }, 3000);
                    } else {
                        qrResult.innerHTML = `<p class="error">❌ Gagal: ${data.message}</p>`;
                    }
                })
                .catch(err => {
                    qrResult.innerHTML = `<p class="error">❌ Error Koneksi: Pastikan laptop/server menyala.</p>`;
                });
        }

        // --- 3. KAMERA ---
        const html5QrCode = new Html5Qrcode("qr-reader");
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        function startCamera() {
            html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
                isCameraRunning = false;
                html5QrCode.stop().then(() => {
                    handleAttendance(extractToken(decodedText));
                });
            })
            .then(() => {
                isCameraRunning = true;
                toggleCamBtn.innerText = "Matikan Kamera";
            })
            .catch(err => {
                console.warn("Kamera tidak aktif:", err);
                toggleCamBtn.style.display = "none";
            });
        }

        startCamera();

        toggleCamBtn.addEventListener('click', () => {
            if (isCameraRunning) {
                html5QrCode.stop().then(() => {
                    isCameraRunning = false;
                    toggleCamBtn.innerText = "Aktifkan Kamera";
                    qrResult.innerHTML = '<p style="font-size: 0.8rem; color: #888;">Kamera dimatikan.</p>';
                });
            } else {
                startCamera();
            }
        });

        // --- 4. UPLOAD GAMBAR ---
        fileInput.addEventListener('change', e => {
            if (e.target.files.length === 0) return;
            const imageFile = e.target.files[0];

            qrResult.innerHTML = '<p style="color: var(--accent);">🔍 Mencari kode di gambar...</p>';

            setTimeout(() => {
                html5QrCode.scanFile(imageFile, true)
                .then(decodedText => {
                    handleAttendance(extractToken(decodedText));
                })
                .catch(err => {
                    qrResult.innerHTML = `
                        <div class="error">
                            <p>❌ Kode tidak ditemukan di gambar.</p>
                            <p style="font-size: 0.8rem; font-weight: normal; margin-top: 5px;">
                                Silakan gunakan <b>Opsi 2</b> (Input Token Manual) di bawah jika gambar terus gagal.
                            </p>
                        </div>`;
                });
            }, 500);
        });

        function extractToken(text) {
            if (text.includes('token=')) {
                try {
                    const url = new URL(text);
                    return url.searchParams.get('token');
                } catch (e) {
                    const match = text.match(/token=([^&]+)/);
                    return match ? match[1] : text;
                }
            }
            return text;
        }
    </script>
</body>

</html>
</body>

</html>
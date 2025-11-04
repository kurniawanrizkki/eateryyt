// Objek untuk menyimpan instance QrScanner unik per Donasi ID
const scannerMap = {};
// Objek untuk melacak status QR Detected per Donasi ID
const qrDetectedMap = {};

function setResult(donationId, result) {
    console.log(`QR detected for Donation ID ${donationId}: ${result.data}`);

    // Set status detected
    qrDetectedMap[donationId] = true;

    // Stop scanning
    if (scannerMap[donationId]) {
        scannerMap[donationId].stop();
    }

    // Dapatkan elemen form unik
    const info = document.getElementById(`token-qr-ipt-${donationId}`);
    const after_scan_qr = document.getElementById(`after-scan-qr-${donationId}`);

    info.value = result.data;
    after_scan_qr.submit(); // Submit form yang sesuai
}

function clickScanQrModal(donationId) {
    const videoId = `qr-video-${donationId}`; // ID unik video

    // Reset status detection saat modal dibuka
    qrDetectedMap[donationId] = false;

    // Inisialisasi QrScanner jika belum ada untuk ID ini
    if (!scannerMap[donationId]) {
        const videoElement = document.getElementById(videoId);

        // Buat instance QrScanner baru
        const scanner = new QrScanner(videoElement, result => {
            // Hanya jalankan setResult jika QR belum terdeteksi untuk donasi ini
            if (!qrDetectedMap[donationId]) {
                setResult(donationId, result);
            }
        }, {
            onDecodeError: error => {
                // Handle error per donasi ID
            },
            highlightScanRegion: true,
            highlightCodeOutline: true,
        });

        scannerMap[donationId] = scanner; // Simpan instance
    }

    // Mulai scanner
    scannerMap[donationId].start().catch(error => {
        console.error(`Gagal memulai kamera untuk Donasi ID ${donationId}:`, error);
        alert("Gagal memulai kamera. Pastikan Anda mengizinkan akses kamera.");
    });
}

function closeCamera(donationId) {
    if (scannerMap[donationId]) {
        scannerMap[donationId].stop().then(() => {
            console.log(`Kamera dihentikan untuk Donasi ID: ${donationId}`);
        }).catch(err => {
            console.error(`Gagal menghentikan kamera untuk Donasi ID: ${donationId}`, err);
        });
    }
}

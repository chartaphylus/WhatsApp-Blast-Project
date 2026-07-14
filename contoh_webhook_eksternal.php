<?php
/**
 * =========================================================================
 * CONTOH SCRIPT WEBHOOK UNTUK WEBSITE KLIEN (PIHAK KETIGA)
 * =========================================================================
 * 
 * Simpan file ini di website Anda (misalnya: https://website-anda.com/webhook.php)
 * Kemudian daftarkan URL tersebut ke dalam Dashboard WA API Gateway Anda.
 * 
 * Setiap kali ada pesan WA masuk, WA Gateway akan mengirim HTTP POST ke file ini
 * dengan payload JSON berisi data pengirim dan isi pesan.
 */

// 1. Ambil data JSON yang dikirim oleh WA Gateway
$jsonPayload = file_get_contents('php://input');
$data = json_decode($jsonPayload, true);

// Pastikan data valid
if (!$data || !isset($data['message'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid Payload"]);
    exit;
}

$pengirim = $data['sender']; // Nomor WA pengirim (misal: 62812...c.us)
$pesanMasuk = trim($data['message']);
$namaPengirim = $data['name'] ?? 'User';
$sessionIdGateway = $data['session_id'] ?? null; // Menunjukkan pesan ini masuk melalui Bot Nomor WA yang mana

// Variabel untuk menampung balasan
$balasan = "";

// 2. TENTUKAN KATA KUNCI PERINTAH (COMMAND) DI SINI
// Bagian ini menangkap perintah seperti "!nim123456"
if (preg_match('/^!nim(\d+)$/i', $pesanMasuk, $matches)) {
    
    // Ini adalah angka/teks yang dimasukkan user setelah kata kunci !nim
    $parameter_pencarian = $matches[1]; // misal: 123456
    
    // 3. KONEKSI KE DATABASE WEBSITE TUJUAN (SESUAIKAN DENGAN DB ANDA)
    $host = '127.0.0.1';
    $db   = 'nama_database_kampus';
    $user = 'root';
    $pass = '';
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // 4. UBAH QUERY INI SESUAI TABEL DATABASE ANDA
        $stmt = $pdo->prepare("SELECT * FROM tabel_mahasiswa WHERE nim = :nim LIMIT 1");
        $stmt->execute(['nim' => $parameter_pencarian]);
        $data_mhs = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // 5. UBAH FORMAT TAMPILAN BALASAN INI
        if ($data_mhs) {
            $balasan = "🎓 *DATA MAHASISWA DITEMUKAN*\n\n"
                     . "NIM: " . $data_mhs['nim'] . "\n"
                     . "Nama: " . $data_mhs['nama_lengkap'] . "\n"
                     . "Prodi: " . $data_mhs['program_studi'] . "\n"
                     . "Status: *" . $data_mhs['status_aktif'] . "*\n\n"
                     . "Gunakan perintah lain untuk info lebih lanjut.";
        } else {
            $balasan = "❌ Maaf, data dengan NIM *$parameter_pencarian* tidak ditemukan.";
        }
        
    } catch (PDOException $e) {
        $balasan = "⚠ Maaf, sedang terjadi gangguan koneksi database sistem kami.";
    }

} elseif (strtolower($pesanMasuk) == '!menu') {
    $balasan = "Halo kak *$namaPengirim*, selamat datang di Sistem Akademik!\n\n"
             . "Ketik perintah berikut:\n"
             . "👉 *!nim[NIM]* (Contoh: !nim123456)\n"
             . "👉 *!jadwal* (Cek jadwal hari ini)\n"
             . "👉 *!bantuan* (Hubungi admin)";

} else {
    // Abaikan jika pesan bukan perintah bot
    // Biarkan $balasan kosong agar tidak membalas
}

// 3. Kembalikan Respons JSON ke WA Gateway
// Jika $balasan tidak kosong, Gateway akan otomatis meneruskannya ke user
header('Content-Type: application/json');

if (!empty($balasan)) {
    echo json_encode([
        "status" => "success",
        "reply" => $balasan
    ]);
} else {
    echo json_encode([
        "status" => "ignored"
    ]);
}

# Panduan Instalasi & Konfigurasi Webhook WA Gateway

Dokumen ini berisi panduan teknis bagi *programmer* atau pengelola website klien (pihak ketiga) tentang cara menerima *request* dari sistem WA API Gateway pusat, dan cara membalasnya dengan data nyata dari *database* internal klien.

---

## 1. Persiapan File Webhook
Sistem Gateway kami akan mengirimkan data *real-time* ke URL website Anda setiap kali ada pesan WhatsApp masuk. Anda hanya perlu menyediakan minimal 1 file (*endpoint*) untuk menerima data tersebut.

1. Salin file template `contoh_webhook_eksternal.php` yang telah kami sediakan.
2. Ganti nama file tersebut sesuai kebutuhan sistem Anda (misalnya `wa-webhook.php`).
3. Letakkan (*upload*) file tersebut ke dalam *public root* atau *hosting* website Anda sehingga bisa diakses secara publik melalui URL (Contoh: `https://domain-anda.com/api/wa-webhook.php`).

---

## 2. Penyesuaian Skrip (Koneksi Data)
Buka file `wa-webhook.php` tersebut menggunakan *text editor* atau IDE Anda. Ada 4 area utama yang **wajib** disesuaikan:

### A. Tentukan Kata Kunci (Command)
Di dalam kode, cari baris fungsi pencocokan *regex* (`preg_match`).
```php
if (preg_match('/^!nim(\d+)$/i', $pesanMasuk, $matches)) {
```
* Ubah teks `!nim` menjadi kata kunci bot yang sesuai dengan bisnis Anda. Misalnya `!resi`, `!cek`, atau `!tagihan`.
* Jika pengguna mengetik `!tagihan12345`, maka angka `12345` akan otomatis ditangkap dan disimpan ke dalam variabel `$parameter_pencarian`.

### B. Konfigurasi Database Internal Anda
Cari area kredensial PDO MySQL:
```php
$host = '127.0.0.1';
$db   = 'nama_database_anda';
$user = 'root';
$pass = 'password_db_anda';
```
Isi dengan kredensial *database* asli milik website Anda. Skrip ini membutuhkan koneksi langsung ke *database* Anda agar dapat melakukan pencarian data.

### C. Sesuaikan Query SQL
Cari baris query SQL *prepare statement*:
```php
$stmt = $pdo->prepare("SELECT * FROM tabel_mahasiswa WHERE nim = :nim LIMIT 1");
$stmt->execute(['nim' => $parameter_pencarian]);
```
Ganti nama tabel (`tabel_mahasiswa`) dan nama kolom (`nim`) agar cocok dengan struktur tabel yang ada di *database* Anda.

### D. Rangkai Format Balasan WhatsApp
Cari blok logika ketika data ditemukan:
```php
$balasan = "🎓 *DATA DITEMUKAN*\n\n"
         . "NIM: " . $data_mhs['nim'] . "\n"
         . "Nama: " . $data_mhs['nama_lengkap'] . "\n"
         . "Status: *" . $data_mhs['status_aktif'] . "*\n\n";
```
* Silakan rangkai teksnya sesuka hati Anda. 
* Gunakan simbol asteris `*teks*` untuk membuat huruf tebal di WhatsApp.
* Anda bisa langsung mencetak nilai dari tabel *database* dengan memanggil key array-nya (misal: `$data_mhs['kolom_tabel_anda']`).

---

## 3. Daftarkan URL ke WA API Gateway
Jika skrip Anda sudah selesai dimodifikasi dan sudah *live* (bisa diakses di internet/jaringan lokal):

1. Berikan URL lengkap dari skrip Anda tersebut (contoh: `https://domain-anda.com/api/wa-webhook.php`) kepada Administrator WA API Gateway.
2. Administrator akan masuk ke *Dashboard*, menekan tombol **"Daftarkan URL Baru"**, dan menyimpan URL Anda ke dalam sistem.
3. **Selesai!** 

Mulai saat ini, setiap kali ada pelanggan/pengguna yang mengirim pesan WhatsApp ke nomor Gateway, pesan tersebut akan langsung dilontarkan ke *website* Anda, dicari datanya oleh *database* Anda, dan dibalas secara instan.

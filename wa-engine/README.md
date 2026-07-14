# WA Engine (WhatsApp API)

Ini adalah layanan engine WhatsApp berbasis Node.js yang menggunakan library `whatsapp-web.js` untuk mengontrol sesi WhatsApp Web secara headless. Sistem ini berfungsi sebagai jembatan antara aplikasi admin (Web Admin) dan server WhatsApp.

## Sistem dan Teknologi
- **Node.js**: Environment untuk menjalankan aplikasi.
- **Express.js**: Framework untuk membuat REST API.
- **WhatsApp-web.js**: Library utama untuk berinteraksi dengan WhatsApp Web.
- **Socket.io**: Digunakan untuk komunikasi real-time (seperti scan QR code).
- **QRCode**: Untuk generate QR Code autentikasi di terminal atau web.

## Cara Instalasi dan Menjalankan

1. **Pastikan Node.js sudah terinstall** di sistem Anda.
2. Masuk ke direktori `wa-engine`:
   ```bash
   cd wa-engine
   ```
3. Install semua dependencies:
   ```bash
   npm install
   ```
4. Jalankan aplikasi:
   ```bash
   node index.js
   ```
5. Buka terminal atau antarmuka yang disediakan untuk melakukan scan QR Code menggunakan aplikasi WhatsApp di HP Anda (fitur Perangkat Taut).
6. Setelah berhasil, layanan API siap menerima request (misal untuk mengirim pesan) dari sistem Web Admin.

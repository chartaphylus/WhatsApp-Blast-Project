# WhatsApp Blast Project

Project ini merupakan sistem terintegrasi untuk kebutuhan pengiriman pesan masal (blast) WhatsApp. Sistem ini dirancang dengan arsitektur terpisah (microservices) untuk membedakan antara antarmuka manajemen (user interface) dengan mesin inti (core engine) yang menangani koneksi langsung ke WhatsApp.

## Struktur Direktori

Project ini terbagi menjadi dua komponen utama:

1. **[`/wa-engine`](./wa-engine/)**
   Ini adalah *Core Engine* berbasis Node.js yang bertugas menjaga koneksi sesi dengan WhatsApp Web. Engine ini menyediakan REST API dan komunikasi real-time (Socket.io) agar sistem lain bisa memerintahkan pengiriman pesan atau mengecek status koneksi WhatsApp.
   
2. **[`/web-admin`](./web-admin/)**
   Ini adalah *Dashboard Aplikasi* berbasis Laravel (PHP). Melalui web admin ini, pengguna dapat mengelola daftar kontak, membuat template pesan, menjadwalkan kampanye (broadcast), dan melihat laporan hasil pengiriman. Web admin akan melakukan request API ke `wa-engine` untuk setiap tugas pengiriman WhatsApp.

## Alur Kerja Sistem

1. Pengguna login ke **Web Admin**.
2. Jika belum terkoneksi, pengguna akan diminta memindai QR Code (disediakan oleh **WA Engine** yang diteruskan ke Web Admin).
3. Setelah nomor WhatsApp terkoneksi, pengguna bisa mengatur kontak dan pesan blast di **Web Admin**.
4. Saat *campaign* berjalan, **Web Admin** akan mengirimkan instruksi pengiriman pesan ke **WA Engine** via API.
5. **WA Engine** memproses instruksi tersebut dan mengirimkan pesan secara nyata melalui protokol WhatsApp Web.
6. Hasil pengiriman (sukses/gagal) dapat diteruskan kembali menggunakan fitur Webhook dari WA Engine ke Web Admin (seperti yang dicontohkan pada `Panduan_Webhook_Klien.md`).

Untuk informasi lebih detail mengenai cara instalasi masing-masing komponen, silakan baca `README.md` di dalam folder `wa-engine` dan `web-admin`.

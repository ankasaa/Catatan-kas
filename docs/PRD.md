# PRD — Catatan Kas

## 1. Ringkasan

Aplikasi web (PWA) untuk mencatat pemasukan dan pengeluaran pribadi dengan sesedikit mungkin langkah. Dipakai di HP (saat belanja) dan di laptop. Pengguna saat ini satu orang (pemilik), tetapi data dirancang per pengguna supaya multi-user tidak butuh bongkar database.

## 2. Tujuan dan ukuran keberhasilan

| Tujuan | Ukuran |
|---|---|
| Mencatat secepat mungkin | Dari layar utama: ketik nominal lalu Enter. Tanpa pindah halaman |
| Total terasa realtime | Total hari ini dan ringkasan bulan berubah di layar kurang dari 100 ms setelah simpan (pembaruan optimistik, dikonfirmasi server) |
| Aman dipakai di tempat sinyal buruk | Transaksi tetap tercatat di perangkat dan terkirim otomatis saat online |
| Angka bulan lalu bisa dipercaya | Bulan yang dibekukan tidak bisa berubah tanpa jejak (audit log) |

## 3. Scope MVP (dikerjakan)

| Area | Isi | Frame |
|---|---|---|
| Login | Lanjutkan dengan Google. Tanpa password | Login desktop dan mobile |
| Catat cepat | Jenis, nominal, kategori, catatan, tanggal, Simpan. State: normal, kosong, error nominal, offline, loading | Catat cepat desktop dan mobile, empat state |
| Total | Keluar, masuk, selisih hari ini. Ringkasan bulan berjalan. Daftar transaksi hari ini. Batalkan terakhir | Catat cepat |
| Riwayat | Cari, filter (periode, kategori, jenis), paginasi, edit, hapus | Riwayat desktop dan mobile, modal dan bottom sheet edit |
| Laporan | Bulanan dan tahunan, tren 6 bulan, kategori terbesar, rekap bulanan | Laporan desktop dan mobile |
| Tutup periode | Pemeriksaan, bekukan (dengan dialog konfirmasi), buka kembali (alasan wajib), audit log | Tutup periode desktop dan dua dialog |
| Offline | Antrean transaksi di perangkat dan sinkron otomatis | Catat cepat, state offline |

## 4. Di luar MVP (dilarang dikerjakan)

Fitur berikut dilarang walau ada petunjuknya di desain atau terlihat mudah:

- Jatah harian dan sisa jatah
- Anggaran per kategori (tidak ada menunya di sidebar, jangan ditambahkan)
- Halaman Pengaturan dan kategori kustom (menu "Pengaturan" tampil nonaktif, lihat `BUSINESS-RULES.md` L-05)
- Notifikasi push, email, ringkasan harian
- Ekspor ke Google Sheets, simpan PDF ke Google Drive (tombolnya tampil nonaktif), Calendar, Gmail
- Transaksi berulang, banyak dompet atau akun, transfer antar akun
- Foto struk, import CSV
- Multi-user, berbagi dompet, peran dan hak akses
- Sinkron realtime antar perangkat (WebSocket)
- Insight otomatis, template atau tombol favorit, kunci aplikasi (PIN atau biometrik)

## 5. Pengguna dan perangkat

- Satu pengguna pemilik, login Google.
- Desktop (acuan lebar 1440) dan mobile (acuan lebar 390). Satu basis kode, dua layout.

## 6. Non-goals

- Bukan aplikasi akuntansi (tidak ada jurnal, neraca, pajak).
- Bukan aplikasi native. PWA saja.
- Tidak ada mata uang selain Rupiah.

## 7. Risiko yang diketahui

| Risiko | Penanganan |
|---|---|
| Hosting belum terbukti | Deploy kerangka kosong di irisan 0 (lihat `BUILD-PLAN.md`) |
| Desain belum mencakup semua layar (Pengaturan, tab Lainnya, Tutup periode mobile, logout) | Lihat keputusan terbuka di `BUSINESS-RULES.md` bagian 12 |
| Offline dari nol tanpa sinyal belum dijamin | Dicatat sebagai batas MVP |

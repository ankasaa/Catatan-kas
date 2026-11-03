# FRAME-MAP — Catatan Kas

File Figma: key `eBJwrFi4IZ6KjvMv1gSQMz`, halaman "Wireframe". Sebut frame lewat node ID saat memakai Figma MCP.
Path file React menyesuaikan struktur starter kit yang terpasang. Jangan memindahkan file bawaan tanpa alasan.

## 1. Daftar frame

| Node ID | Nama frame | Ukuran | Route atau konteks | Keterangan |
|---|---|---|---|---|
| `15:2` | Desktop / Login | 1440×900 | `GET /login` (tamu) | Tombol "Lanjutkan dengan Google" |
| `15:10` | Mobile / Login | 390×844 | `GET /login` (tamu) | Versi mobile |
| `1:2` | Desktop / Catat cepat | 1440×900 | `GET /catat` | Layar utama setelah login. Kartu catat cepat, tiga total, daftar hari ini, strip bulan |
| `2:2` | Mobile / Catat cepat | 390×844 | `GET /catat` | Keypad angka, total ringkas, bottom nav |
| `14:2` | Desktop / Catat cepat - Kosong | 1440×900 | `GET /catat` | Belum ada transaksi hari ini |
| `14:96` | Desktop / Catat cepat - Error nominal | 1440×900 | `GET /catat` | Nominal kosong atau 0 |
| `14:190` | Desktop / Catat cepat - Offline | 1440×900 | `GET /catat` | Ada transaksi menunggu sinkron |
| `14:289` | Desktop / Catat cepat - Loading | 1440×900 | `GET /catat` | Data hari ini sedang dimuat |
| `5:2` | Desktop / Riwayat | 1440×900 | `GET /riwayat` | Tabel, filter, paginasi |
| `6:2` | Mobile / Riwayat | 390×844 | `GET /riwayat` | Dikelompokkan per hari |
| `15:99` | Desktop / Edit transaksi (modal) | 1440×900 | modal di atas `/riwayat` | Edit dan hapus |
| `15:309` | Mobile / Edit transaksi (bottom sheet) | 390×844 | sheet di atas `/riwayat` | Edit dan hapus |
| `5:233` | Desktop / Laporan | 1440×900 | `GET /laporan` | Bulanan dan Tahunan |
| `6:143` | Mobile / Laporan | 390×844 | `GET /laporan` | Versi ringkas |
| `2:80` | Desktop / Tutup periode | 1440×900 | `GET /tutup-periode` | Daftar periode, ringkasan, pemeriksaan |
| `15:433` | Desktop / Tutup periode - Konfirmasi bekukan | 1440×900 | dialog di atas `/tutup-periode` | Kotak centang konfirmasi |
| `15:543` | Desktop / Tutup periode - Buka kembali | 1440×900 | dialog di atas `/tutup-periode` | Alasan wajib |

Tidak ada frame untuk: Pengaturan, tab "Lainnya" mobile, Tutup periode mobile, logout. Menu "Anggaran" tidak ada di sidebar. Lihat `BUSINESS-RULES.md` bagian 12.

## 2. Route dan endpoint

| Method dan path | Fungsi |
|---|---|
| `GET /login` | Halaman login (tamu) |
| `GET /auth/google/redirect` dan `GET /auth/google/callback` | Alur Google OAuth (Socialite). Pengguna baru: buat user dan kategori bawaan (K-02) |
| `GET /` | Arahkan ke `/catat` bila login, ke `/login` bila tamu |
| `GET /catat` | Layar Catat cepat. Props: transaksi hari ini, total hari ini, total bulan, kategori, status periode |
| `POST /transactions` | Simpan transaksi (UUID dari klien, idempoten) |
| `PATCH /transactions/{id}` | Edit transaksi |
| `DELETE /transactions/{id}` | Hapus (soft delete). Dipakai juga oleh "Batalkan terakhir" |
| `POST /transactions/sync` | Kirim antrean offline (batch, idempoten) |
| `GET /riwayat` | Daftar. Query: `q`, `period`, `category`, `type`, `page` |
| `GET /laporan` | Laporan. Query: `mode` (bulanan atau tahunan), `period` |
| `GET /tutup-periode` | Daftar periode dan detail periode terpilih (`period`) |
| `POST /periods/{period}/freeze` | Bekukan (`period` = `YYYY-MM`) |
| `POST /periods/{period}/reopen` | Buka kembali. Body: `reason` |

Semua route kecuali login dan OAuth butuh autentikasi. Satu route `/catat` melayani desktop dan mobile: yang berbeda hanya layout (peralihan di `lg`, L-03).

## 3. Komponen yang dipakai ulang

Bangun sebagai komponen bersama (lihat `docs/UI-COPY.md` untuk teks):

| Komponen | Dipakai di |
|---|---|
| Sidebar (nama aplikasi, 5 item menu, status sinkron di bawah) | semua halaman desktop setelah login |
| Bottom nav (Catat, Riwayat, Laporan, Lainnya) | semua halaman mobile setelah login |
| Pill dan chip (status, kategori) | Catat cepat, Riwayat, Tutup periode |
| Toggle jenis Keluar/Masuk | Catat cepat, Edit transaksi |
| Input nominal (awalan Rp, pemisah ribuan) | Catat cepat, Edit transaksi |
| Keypad angka | Catat cepat mobile |
| Kartu total (label dan angka) | Catat cepat, Laporan |
| Baris transaksi | Catat cepat (daftar hari ini), Riwayat |
| Modal (desktop) dan bottom sheet (mobile) | Edit transaksi, dialog Tutup periode |
| Filter bar dan paginasi | Riwayat |
| Grafik batang 6 bulan (keluar dan masuk) | Laporan |
| Daftar kategori terbesar dengan batang progres | Laporan |
| Daftar periode dengan pill status | Tutup periode |
| Daftar pemeriksaan (kotak centang) | Tutup periode |

## 4. Urutan membaca frame (disarankan)

`1:2`, `2:2`, empat state Catat cepat (`14:2`, `14:96`, `14:190`, `14:289`), `15:2`, `15:10`, `5:2`, `6:2`, `15:99`, `15:309`, `5:233`, `6:143`, `2:80`, `15:433`, `15:543`.
Satu frame per langkah. Jangan membaca semuanya sekaligus.

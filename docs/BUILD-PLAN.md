# BUILD-PLAN — Catatan Kas

Dikerjakan per irisan vertikal: tiap irisan menghasilkan sesuatu yang bisa dicoba. Selesaikan dan verifikasi satu irisan sebelum pindah ke yang berikutnya.
Setiap irisan memakai alur kerja di `AGENTS.md` bagian 5 dan laporan akhir bagian 9.

## Irisan 0 — Fondasi

| Langkah | Hasil |
|---|---|
| Buat repo Git. Salin `AGENTS.md`, `opencode.json`, dan folder `docs/` | Wadah dokumen |
| `laravel new catatan-kas` dengan starter kit React dan Pest. Commit pertama | Kerangka bersih |
| `compose.yaml` untuk PostgreSQL. Atur `.env`. Jalankan migrasi bawaan | Database lokal jalan |
| Pasang Laravel Boost (dev) dan coba daftarkan MCP-nya | Boost jalan atau dicatat gagal |
| Tambah variabel di `.env.example`: `APP_TIMEZONE`, `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` (tanpa nilai rahasia) | Konfigurasi terdokumentasi |
| Terapkan token dari `docs/DESIGN-TOKENS.md` (warna, Inter, radius). Bangun layout shell: sidebar desktop dan bottom nav mobile | Semua halaman berbagi kerangka ini |
| Deploy kerangka kosong ke hosting pilihan (uji asap) | Hosting terbukti jalan atau diganti lebih awal |

Selesai bila: aplikasi tampil di lokal dengan layout shell, tes bawaan lulus, dan hasil uji hosting dilaporkan apa adanya.

## Irisan 1 — Login Google

- Frame: `15:2`, `15:10`
- Socialite, hapus register dan password (commit terpisah), buat kategori bawaan saat login pertama (K-02), isi `users.timezone` dari `APP_TIMEZONE` (L-12).
- Selesai bila: login Google berhasil dan mengarah ke `/catat`. Tes: pengguna baru mendapat 5 kategori, tamu diarahkan ke `/login`.

## Irisan 2 — Catat cepat (online)

- Frame: `1:2`, `2:2`, `14:2`, `14:96`, `14:289`
- Aturan: T-01 sampai T-07, S-01 sampai S-07, U-01 sampai U-03, K-03.
- Selesai bila: ketik nominal lalu Enter menyimpan dan mengubah total hari ini dan ringkasan bulan seketika. State kosong, error, dan loading sesuai frame. Tes Pest untuk tiap aturan di atas, termasuk isolasi antar pengguna.

## Irisan 3 — Riwayat dan edit

- Frame: `5:2`, `6:2`, `15:99`, `15:309`
- Aturan: H-01 sampai H-07, T-08 sampai T-10, P-07, P-10.
- Jangan mengerjakan Q-02 (konfirmasi hapus) sebelum ada keputusan.
- Selesai bila: filter, paginasi, edit, dan hapus jalan. Periode beku menampilkan ikon kunci (data beku dibuat lewat factory untuk tes).

## Irisan 4 — Laporan

- Frame: `5:233`, `6:143`
- Aturan: F-08, P-09, S-07.
- Selesai bila: mode Bulanan dan Tahunan, tren 6 bulan, kategori terbesar, dan rekap bulanan sesuai frame. Angka cocok dengan data seeder yang konsisten (bagian 10 `BUSINESS-RULES.md`).

## Irisan 5 — Tutup periode

- Frame: `2:80`, `15:433`, `15:543`
- Aturan: P-01 sampai P-11, R-01 sampai R-04, L-06 sampai L-09, L-13.
- Selesai bila: pemeriksaan, bekukan dengan dialog, buka kembali dengan alasan wajib, snapshot, dan audit log berjalan. Tes: periode beku menolak tambah, edit, dan hapus (HTTP 422, `period_frozen`). Tombol Drive dan Sheets tampil nonaktif.

## Irisan 6 — Offline dan PWA

- Frame: `14:190`
- Aturan: O-01 sampai O-06.
- Selesai bila: tanpa sinyal, transaksi tetap tercatat dan total tetap berubah. Saat online, antrean terkirim otomatis tanpa data ganda. Q-03 harus sudah diputuskan sebelum menangani penolakan sinkron.

## Prompt pembuka untuk OpenCode

Tempel ini di sesi OpenCode pertama:

> Baca `AGENTS.md` lalu semua file di `docs/`. Setelah itu tulis ringkasan pemahamanmu dalam maksimal 15 baris: tujuan aplikasi, scope MVP, tiga hal yang dilarang, dan semua keputusan terbuka (BUSINESS-RULES bagian 12). Jangan menulis kode dulu. Setelah saya setuju, kerjakan Irisan 0 saja. Untuk membaca Figma pakai MCP `figma-desktop` dengan node ID dari `docs/FRAME-MAP.md`, satu frame per langkah.

Prompt untuk irisan berikutnya:

> Kerjakan Irisan {n} di `docs/BUILD-PLAN.md`. Ikuti `AGENTS.md` bagian 5. Baca frame yang tercantum satu per satu. Tulis rencana dulu dan tunggu persetujuanku sebelum menulis kode. Di akhir, laporkan sesuai `AGENTS.md` bagian 9.

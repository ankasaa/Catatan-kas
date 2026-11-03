# AGENTS.md — Catatan Kas

Aplikasi pencatat pemasukan dan pengeluaran pribadi. Aturan di file ini mengikat semua agent (OpenCode dan lainnya).
Jika permintaan pengguna bertentangan dengan file ini, berhenti dan tanyakan dulu.

## 1. Tujuan dan prinsip

- Kecepatan input adalah fitur utama. Setelah login, pengguna langsung berada di layar Catat cepat dan mencatat dengan: ketik nominal, tekan Enter.
- Desain di Figma adalah wireframe low-fi (abu-abu). Tugasmu meniru struktur, ukuran, dan teksnya. Bukan memperindah, bukan menambah elemen.
- Lebih baik bertanya atau menulis "tidak ada di desain" daripada menebak.

## 2. Sumber kebenaran (urutan prioritas)

1. `docs/PRD.md` — scope MVP dan fitur yang dilarang (tahap 2)
2. `docs/BUSINESS-RULES.md` — perilaku, angka, keputusan terkunci, keputusan terbuka
3. Figma lewat MCP `figma-desktop` — struktur dan ukuran. Peta frame ada di `docs/FRAME-MAP.md`
4. `docs/UI-COPY.md` — teks UI persis (salin apa adanya)
5. `docs/DESIGN-TOKENS.md` — warna, tipografi, radius, spasi
6. `docs/DATA-MODEL.md` — tabel, kolom, indeks
7. `docs/BUILD-PLAN.md` — urutan pengerjaan (irisan) dan kriteria selesai

Jika dua sumber bertentangan, berhenti dan tanyakan. Jangan memilih sendiri.

## 3. Aturan anti-halusinasi

Dilarang:

1. Menambah elemen UI, halaman, tombol, ikon, warna, animasi, atau teks yang tidak ada di desain atau `docs/UI-COPY.md`. Butuh elemen baru: tanya dulu.
2. Mengerjakan fitur tahap 2 (lihat `docs/PRD.md` bagian 4), walau menu atau tombolnya terlihat di desain atau mudah ditambahkan.
3. Mengarang nama paket, versi, flag perintah, atau API. Verifikasi dulu dengan `composer show`, `npm ls`, `php artisan list`, dokumentasi resmi, atau tool dokumentasi Laravel Boost bila tersedia. Nama skrip npm dibaca dari `package.json`, bukan ditebak.
4. Mengklaim "sudah jalan", "tes lulus", atau "mirip desain" tanpa bukti. Sebutkan perintah yang dijalankan dan hasilnya. Jika tidak bisa menjalankan, tulis "tidak diverifikasi".
5. Menyalin mentah kode referensi dari `get_design_context` (React + Tailwind). Itu bahan bacaan. Pakai komponen shadcn/ui dan layout starter kit.
6. Mengubah aturan bisnis supaya tes lulus. Jika aturan terlihat salah, laporkan dan tanyakan.
7. Memakai angka dummy dari Figma sebagai fixture tes. Data dummy Figma tidak sepenuhnya konsisten (lihat `docs/BUSINESS-RULES.md` bagian 10).
8. Menebak frame. Jika MCP menjawab "nothing is selected", minta node ID dari `docs/FRAME-MAP.md` atau tanya pengguna.
9. Mengerjakan item di `docs/BUSINESS-RULES.md` bagian 12 (keputusan terbuka) sebelum pengguna memutuskan.

Jika sesuatu tidak terlihat di desain, tulis persis: "tidak ada di desain" lalu ajukan pertanyaan.

## 4. Cara memakai Figma MCP

- Server: `figma-desktop` (`http://127.0.0.1:3845/mcp`). Aplikasi Figma Desktop harus tetap terbuka.
- File: key `eBJwrFi4IZ6KjvMv1gSQMz`, halaman "Wireframe", 17 frame. Sebut frame lewat node ID (lihat `docs/FRAME-MAP.md`).
- Baca satu frame per langkah. `get_design_context` lambat untuk frame besar (sekitar 17 detik).
- Variabel Figma kosong (warna adalah hex mentah). Token dibuat sendiri dari `docs/DESIGN-TOKENS.md`.
- Jika MCP tidak tersedia: pakai PNG di `docs/design/screens/` bila ada. Jika tidak ada, minta pengguna membuka Figma Desktop. Jangan membuat desain dari ingatan.

## 5. Alur kerja untuk setiap tugas

1. Baca bagian terkait di `docs/`.
2. Baca frame terkait (screenshot dan design context).
3. Tulis rencana singkat (5–10 baris): file yang disentuh, elemen desain yang dicakup, hal yang tidak ada di desain.
4. Tulis tes Pest untuk aturan bisnis lebih dulu.
5. Implementasi kecil, commit kecil.
6. Verifikasi dengan perintah di bagian 6.
7. Bandingkan hasil dengan screenshot frame, lalu laporkan memakai format bagian 9.

## 6. Stack dan perintah

| Lapisan | Pilihan |
|---|---|
| Framework | Laravel 13 (wajib PHP 8.3 atau lebih baru; terverifikasi dari dokumentasi rilis Laravel 13) |
| Frontend | Starter kit React resmi Laravel: Inertia, TypeScript, Tailwind 4, shadcn/ui |
| Login | `laravel/socialite` (Google saja). Tidak ada register dan password |
| Database | PostgreSQL (lokal lewat Docker `compose.yaml`) |
| Ikon | `lucide-react` |
| Grafik | Recharts lewat komponen chart shadcn |
| Format | `Intl.NumberFormat('id-ID')` dan `date-fns` |
| Offline | `vite-plugin-pwa` dan `dexie` (IndexedDB) |
| Kualitas | Pest, Pint, Larastan |
| Bantuan agent | Laravel Boost (dev) |

Perintah (sesuaikan dengan hasil `package.json` dan `composer.json`):

- Tes: `php artisan test` (atau `./vendor/bin/pest`)
- Format: `./vendor/bin/pint`
- Analisis statis: `./vendor/bin/phpstan analyse`
- Frontend: `npm run dev`, `npm run build`. Untuk cek tipe dan lint, pakai skrip yang benar-benar ada di `package.json`.

Tidak dipakai di MVP: Livewire, Filament, Sanctum, Redis, queue worker, scheduler. Jangan menambahkannya.

## 7. Konvensi kode

- Semua query data pengguna wajib di-scope ke pengguna yang login, dan ada tes isolasi antar pengguna.
- Uang: bilangan bulat rupiah (`bigint`). Tidak pernah float.
- Waktu disimpan UTC. Tampilan dan perhitungan "hari" atau "bulan" memakai zona waktu pengguna.
- Teks UI Bahasa Indonesia. Kode, nama kolom, dan nama kelas Bahasa Inggris.
- Validasi di FormRequest. Logika bisnis di kelas Action atau Service. Controller tipis (supaya mudah dijadikan API nanti).
- Rahasia tidak pernah masuk repo. `.env` tidak di-commit. `.env.example` tanpa nilai rahasia.
- Jangan menghapus file bawaan starter kit tanpa alasan tertulis. Penghapusan register dan password dilakukan di commit terpisah.
- Satu commit = satu perubahan yang bisa dijelaskan dalam satu kalimat.

## 8. Hal yang belum diverifikasi (jangan dianggap fakta)

- Hosting (Vercel atau lainnya): batas paket gratis, cold start, dukungan container. Uji dengan deploy kerangka kosong.
- Konfigurasi Laravel Boost untuk OpenCode. Coba dulu sebelum diandalkan.
- Struktur file persis starter kit React yang terpasang. Baca langsung dari repo.
- Perilaku offline saat membuka aplikasi dari nol tanpa sinyal (MVP hanya menjamin saat aplikasi sudah termuat).

## 9. Format laporan di akhir tiap tugas

1. Yang dikerjakan (frame ID menjadi file).
2. Perintah verifikasi dan hasilnya (tes, lint, build).
3. Elemen desain yang belum tercakup atau tidak ada di desain.
4. Pertanyaan terbuka.

## 10. Definisi selesai (per halaman)

- Semua elemen di frame terkait ada, dan tidak ada elemen tambahan.
- Teks sama persis dengan `docs/UI-COPY.md`.
- Warna, tipografi, radius, dan spasi sesuai `docs/DESIGN-TOKENS.md`.
- Aturan bisnis terkait punya tes Pest dan tes lulus.
- Layout desktop dan mobile sama-sama ada (kecuali halaman yang memang hanya satu versi, lihat `docs/FRAME-MAP.md`).
- Laporan akhir ditulis sesuai bagian 9.

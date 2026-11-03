# BUSINESS-RULES — Catatan Kas

Aturan di sini harus punya tes Pest. Kode aturan (F-01, T-01, dst.) dipakai di nama tes dan pesan commit.
Bagian 11 berisi keputusan yang sudah dikunci. Bagian 12 berisi keputusan yang belum diambil: jangan dikerjakan sebelum pengguna memutuskan.

## 1. Format tampilan

| Kode | Aturan |
|---|---|
| F-01 | Rupiah: `Rp 85.000` (titik sebagai pemisah ribuan, satu spasi setelah `Rp`) |
| F-02 | Nilai negatif: `-Rp 85.000`. Selisih hari ini bisa negatif |
| F-03 | Di daftar transaksi, pengeluaran diberi `-` dan pemasukan diberi `+` (contoh `-Rp 35.000`, `+Rp 8.000.000`) |
| F-04 | Tanggal header: `Selasa, 3 November 2026`. Label periode: `November 2026` |
| F-05 | Baris riwayat desktop: `3 Nov  •  12:10`. Ada dua spasi di kiri dan kanan tanda `•` |
| F-06 | Bulan singkat: Jan, Feb, Mar, Apr, Mei, Jun, Jul, Agu, Sep, Okt, Nov, Des |
| F-07 | Jam 24 jam, format `HH:mm` |
| F-08 | Persentase kategori dibulatkan ke bilangan bulat |

## 2. Transaksi

| Kode | Aturan |
|---|---|
| T-01 | Wajib: jenis (Keluar atau Masuk) dan nominal. Opsional: kategori, catatan, tanggal (default hari ini), jam (default saat simpan) |
| T-02 | Nominal bilangan bulat lebih dari 0 dan paling banyak 999.999.999.999. Input hanya menerima digit dan menampilkan pemisah ribuan saat mengetik |
| T-03 | Nominal kosong atau 0: tampilkan error inline (teks di `UI-COPY.md`), jangan simpan, fokus tetap di kolom nominal |
| T-04 | Setelah simpan berhasil: kolom nominal dan catatan dikosongkan, fokus kembali ke nominal, jenis dan kategori terakhir dipertahankan |
| T-05 | Catatan paling banyak 255 karakter |
| T-06 | ID transaksi adalah UUID yang dibuat di klien (untuk idempotensi sinkron, lihat O-03) |
| T-07 | Tanggal tidak boleh di masa depan (L-10) |
| T-08 | Transaksi bertanggal di periode beku ditolak server (lihat P-07) |
| T-09 | Hapus transaksi adalah soft delete (L-11). Transaksi terhapus tidak dihitung di total mana pun |
| T-10 | Edit transaksi: jenis, nominal, tanggal, jam, kategori, catatan. Memindahkan tanggal ke periode beku juga ditolak |

## 3. Total

| Kode | Aturan |
|---|---|
| S-01 | Keluar hari ini = jumlah transaksi pengeluaran bertanggal hari ini (zona waktu pengguna) |
| S-02 | Masuk hari ini = jumlah transaksi pemasukan bertanggal hari ini |
| S-03 | Selisih hari ini = Masuk hari ini dikurangi Keluar hari ini |
| S-04 | Ringkasan bulan = jumlah keluar dan masuk untuk bulan kalender berjalan |
| S-05 | Transaksi bertanggal mundur masuk ke total tanggalnya sendiri. Kartu "hari ini" hanya berubah bila tanggalnya hari ini |
| S-06 | Setelah simpan, edit, atau hapus, total di layar berubah seketika (optimistik) lalu disamakan dengan jawaban server |
| S-07 | Dua jalur hitung (harian dan bulanan) harus memberi angka yang cocok. Ada tes konsistensi untuk ini |

## 4. Batalkan terakhir

| Kode | Aturan |
|---|---|
| U-01 | Tombol "Batalkan terakhir" menghapus (soft delete) transaksi yang paling akhir dibuat pengguna |
| U-02 | Hanya satu langkah. Tidak ada ulangi (redo) |
| U-03 | Nonaktif bila tidak ada transaksi hari ini atau bila periode transaksi itu sudah beku |

## 5. Kategori

| Kode | Aturan |
|---|---|
| K-01 | Lima kategori bawaan, urutan tetap: Makan, Transport, Belanja, Tagihan, Lainnya |
| K-02 | Dibuat otomatis saat pengguna pertama kali login |
| K-03 | Kategori boleh kosong saat mencatat. Di Riwayat tampil sebagai "Tanpa kategori" |
| K-04 | Kategori kosong menghalangi pembekuan periode (lihat P-04) |
| K-05 | Kategori kustom dan halaman pengelolaannya bukan MVP |

## 6. Periode dan pembekuan

| Kode | Aturan |
|---|---|
| P-01 | Periode adalah bulan kalender menurut zona waktu pengguna. Kunci periode: `YYYY-MM` |
| P-02 | Status yang ditampilkan: **Terbuka** (bulan berjalan), **Siap dibekukan** (bulan lewat, belum beku), **Dibekukan** |
| P-03 | Hanya bulan yang sudah lewat yang bisa dibekukan (L-07) |
| P-04 | Pemeriksaan sebelum bekukan: (1) semua transaksi bulan itu punya kategori; (2) total harian cocok dengan ringkasan bulan; (3) tidak ada transaksi menunggu sinkron di perangkat. Item 4 "Catatan koreksi sudah ditinjau" hanya informasi (L-06) |
| P-05 | Tombol "Bekukan periode" aktif jika pemeriksaan 1 sampai 3 lulus. Klik membuka dialog konfirmasi |
| P-06 | Dialog konfirmasi: tombol konfirmasi aktif hanya jika kotak "Saya sudah memeriksa angka periode ini" dicentang. Sukses: simpan snapshot, ubah status, tulis audit `period.freeze` |
| P-07 | Selama beku, tambah, edit, dan hapus transaksi bertanggal di periode itu ditolak server dengan HTTP 422 dan kode `period_frozen` (L-09) |
| P-08 | Snapshot berisi: total masuk, total keluar, selisih, jumlah transaksi, total per kategori, waktu beku, pengguna yang membekukan |
| P-09 | Laporan untuk periode beku membaca snapshot, bukan menghitung ulang |
| P-10 | UI periode beku: tombol Edit dan Hapus diganti ikon kunci (desktop), geser untuk edit dinonaktifkan (mobile). Transaksi hanya bisa dilihat |
| P-11 | Koreksi untuk bulan beku dicatat sebagai transaksi baru di bulan berjalan, atau lewat buka kembali (bagian 7) |

## 7. Buka kembali

| Kode | Aturan |
|---|---|
| R-01 | Dialog "Buka kembali {periode}?" memuat kolom "Alasan (wajib)". Tombol "Buka kembali" aktif hanya jika alasan terisi (setelah dipangkas spasi, tidak kosong, paling banyak 500 karakter) |
| R-02 | Boleh untuk periode beku mana pun (L-08) |
| R-03 | Sukses: status periode kembali menjadi Siap dibekukan, audit `period.reopen` ditulis lengkap dengan alasan dan snapshot lama di `meta` |
| R-04 | Saat dibekukan ulang, snapshot baru menggantikan yang lama |

## 8. Riwayat

| Kode | Aturan |
|---|---|
| H-01 | Filter: pencarian (catatan atau nominal), periode (bulan), kategori, jenis (Semua, Keluar, Masuk) |
| H-02 | Pencarian nominal mencocokkan angka tanpa titik (`35000` cocok dengan `Rp 35.000`) |
| H-03 | Urutan: terbaru dulu (tanggal lalu jam) |
| H-04 | Desktop: tabel dengan kolom Tanggal, Catatan, Kategori, Jenis, Nominal, Aksi. 8 baris per halaman, tombol Sebelumnya dan Berikutnya |
| H-05 | Ringkasan di atas daftar ("24 transaksi ...") mengikuti filter yang aktif |
| H-06 | Mobile: dikelompokkan per hari dengan subtotal bersih harian. Geser ke kiri membuka edit atau hapus. Tanpa tombol halaman (muat berikutnya saat digulir) |
| H-07 | Edit: modal di desktop, bottom sheet di mobile. Tombol Hapus transaksi, Batal, Simpan perubahan |

## 9. Offline dan sinkron

| Kode | Aturan |
|---|---|
| O-01 | Transaksi baru disimpan dulu ke IndexedDB (Dexie) dengan UUID. Layar langsung diperbarui |
| O-02 | Indikator: "Tersinkron" bila antrean kosong, "Menunggu sinyal (n)" bila ada antrean. Baris yang belum terkirim diberi label "Menunggu" |
| O-03 | Pengiriman idempoten berdasarkan UUID: kirim ulang tidak membuat transaksi ganda |
| O-04 | Pengiriman otomatis saat kembali online dan saat aplikasi dibuka, urut berdasarkan waktu dibuat |
| O-05 | Batas MVP: berlaku saat aplikasi sudah termuat. Membuka halaman dari nol tanpa sinyal tidak dijamin |
| O-06 | Pemeriksaan P-04 nomor 3 dilakukan di klien (antrean kosong) |

## 10. Data seed dan data dummy Figma

- Seeder pengembangan harus menghasilkan data yang konsisten: total harian, ringkasan bulan, dan laporan harus cocok (S-07).
- Angka di Figma hanya contoh. Temuan: di Riwayat mobile, "Senin, 2 Nov" bertotal -Rp 460.000, sedangkan Riwayat desktop memuat tiga transaksi 2 Nov (420.000 + 22.000 + 40.000 = 482.000). Jangan dipakai sebagai fixture tes.
- Kategori terbesar di Laporan (1.450.000 + 920.000 + 750.000 + 450.000 + 180.000 = 3.750.000) konsisten dengan pengeluaran bulan, boleh dijadikan contoh bentuk, bukan fixture.

## 11. Keputusan terkunci (default yang sudah ditetapkan)

Ubah di sini bila tidak setuju. Setelah diubah, perbarui tes terkait.

| Kode | Keputusan |
|---|---|
| L-01 | Tampilan monokrom sesuai wireframe. Tidak ada warna merah atau hijau. Pembeda masuk dan keluar adalah tanda `+` dan `-`. Token `income` dan `expense` tetap disiapkan (nilainya sama dengan `ink`) agar mudah diganti nanti |
| L-02 | Angka `0` di input nominal berwarna `sub` (#737373) sebagai placeholder dan hilang saat mengetik. Angka yang diketik berwarna `ink` (#1F1F1F) |
| L-03 | Peralihan layout desktop ke mobile pada breakpoint `lg` (1024 px) |
| L-04 | Tombol "Simpan PDF ke Drive" dan "Ekspor ke Sheets" ditampilkan dalam keadaan nonaktif (teks `sub`, kursor not-allowed, `aria-disabled`). Tanpa teks tambahan |
| L-05 | Item sidebar "Pengaturan" ditampilkan nonaktif dengan cara yang sama (L-04). Tidak ada route untuknya. Menu "Anggaran" tidak ada di sidebar dan tidak boleh ditambahkan (tahap 2) |
| L-06 | Pemeriksaan "Catatan koreksi sudah ditinjau" hanya informasi dan tidak memblokir pembekuan |
| L-07 | Bulan berjalan tidak bisa dibekukan |
| L-08 | Buka kembali boleh untuk periode beku mana pun |
| L-09 | Penolakan periode beku: HTTP 422, kode `period_frozen`. Teks tambahan yang disetujui: "Periode ini sudah dibekukan." |
| L-10 | Tanggal transaksi tidak boleh di masa depan |
| L-11 | Hapus transaksi memakai soft delete |
| L-12 | Zona waktu pengguna berasal dari `APP_TIMEZONE` di `.env` (disimpan di kolom `users.timezone` saat pengguna dibuat). Agent tidak boleh menebak zona waktu. Jika `.env` belum diisi, tanyakan |
| L-13 | Audit log hanya mencatat `period.freeze` dan `period.reopen` |
| L-14 | Kategori awal fixed (K-01). Tidak ada UI kategori kustom |

## 12. Keputusan terbuka (agent wajib bertanya, jangan dikerjakan)

| Kode | Pertanyaan | Mengapa belum bisa dikerjakan |
|---|---|---|
| Q-01 | Di mana letak dan bagaimana tampilan tombol logout? | Tidak ada di desain mana pun |
| Q-02 | Apakah menghapus transaksi butuh konfirmasi? | Desain tidak punya dialog konfirmasi hapus |
| Q-03 | Apa yang terjadi pada transaksi di antrean offline yang ditolak server karena periodenya sudah beku? | Tidak ada tampilan untuk status gagal |
| Q-04 | Apa isi tab "Lainnya" di mobile, dan bagaimana Tutup periode diakses di mobile? | Tidak ada frame mobile untuk keduanya |
| Q-05 | Apakah halaman Pengaturan (zona waktu, kategori kustom) masuk setelah MVP? | Item menu ada, frame tidak ada |
| Q-06 | Teks persis tombol konfirmasi di dialog bekukan | Cek frame `15:433`. Jika tidak jelas, tanyakan |

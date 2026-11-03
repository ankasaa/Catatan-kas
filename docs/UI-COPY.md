# UI-COPY — Catatan Kas

Teks UI persis seperti di Figma (dibaca langsung dari file `eBJwrFi4IZ6KjvMv1gSQMz`). Salin apa adanya, termasuk tanda `•` dengan dua spasi di kiri dan kanan.
Baris bertanda **(ANOTASI)** adalah catatan desainer di dalam frame, bukan teks yang pasti tampil di UI. Perlakukan sebagai penjelasan perilaku, kecuali pengguna mengonfirmasi bahwa itu teks UI.
Teks yang tidak ada di sini dan tidak ada di desain tidak boleh dibuat sendiri. Pengecualian yang sudah disetujui: "Periode ini sudah dibekukan." (BUSINESS-RULES L-09).

## 1. Global

| Elemen | Teks |
|---|---|
| Nama aplikasi (sidebar) | Catatan Kas |
| Menu sidebar (5 item, urut) | Catat cepat, Riwayat, Laporan, Tutup periode, Pengaturan. Tidak ada menu "Anggaran". "Pengaturan" tampil nonaktif (L-05) |
| Bottom nav mobile | Catat, Riwayat, Laporan, Lainnya |
| Status sinkron | Tersinkron |
| Status offline | Menunggu sinyal (2) |

## 2. Login (`15:2`, `15:10`)

| Elemen | Teks |
|---|---|
| Judul | Catatan Kas |
| Tagline | Catat pemasukan dan pengeluaran dalam hitungan detik. |
| Tombol | Lanjutkan dengan Google |
| Keterangan desktop | Masuk tanpa password. Setelah masuk, kamu langsung ke layar Catat cepat. |
| Keterangan mobile | Masuk tanpa password. |

## 3. Catat cepat (`1:2`, `2:2`)

| Elemen | Teks |
|---|---|
| Tanggal header (desktop) | Selasa, 3 November 2026 (contoh, tanggal dinamis) |
| Judul (mobile) | Catat cepat |
| Toggle jenis | Keluar, Masuk |
| Awalan input | Rp |
| Placeholder nominal | 0 |
| Label nominal (mobile) | Nominal |
| Tombol simpan | Simpan |
| Kategori | Makan, Transport, Belanja, Tagihan, Lainnya |
| Chip tanggal | Tanggal: Hari ini |
| Kolom catatan | Catatan (opsional) |
| Petunjuk (desktop) | Enter untuk simpan  •  Hanya nominal yang wajib diisi |
| Keypad (mobile) | 1 2 3 4 5 6 7 8 9, 000, 0, Hapus |
| Kartu total | Keluar hari ini, Masuk hari ini, Selisih hari ini |
| Daftar | Transaksi hari ini |
| Tombol undo | Batalkan terakhir |
| Ringkasan bulan | Bulan ini: keluar Rp 3.750.000  •  masuk Rp 8.000.000 (contoh angka dinamis) |
| Status periode | Periode November: terbuka |

## 4. State Catat cepat

| Frame | Teks khusus |
|---|---|
| Kosong (`14:2`) | Belum ada transaksi hari ini. Ketik nominal di atas, lalu tekan Enter untuk mencatat transaksi pertama. Ringkasan: `Bulan ini: keluar Rp 0  •  masuk Rp 0` |
| Error nominal (`14:96`) | Ikon `!` dan teks: Nominal harus lebih dari 0. Ketik angka, lalu tekan Enter. |
| Offline (`14:190`) | Status atas: `Menunggu sinyal (2)`. Banner: **Menunggu sinyal** dan teks: Tidak ada sinyal. Transaksi tetap tersimpan di perangkat dan dikirim otomatis saat online. Lencana: `2 menunggu sinkron`. Baris yang belum terkirim diberi label `Menunggu` |
| Loading (`14:289`) | Teks: Memuat... (angka total tidak ditampilkan selama memuat) |

## 5. Riwayat (`5:2`, `6:2`)

| Elemen | Teks |
|---|---|
| Subjudul (desktop) | Cari, filter, dan periksa semua transaksi |
| Pencarian | Cari catatan atau nominal |
| Filter periode | Periode: November 2026 (mobile: Nov 2026) |
| Filter kategori | Semua kategori |
| Filter jenis (desktop) | Semua, Keluar, Masuk |
| Filter jenis (mobile) | Semua jenis |
| Ringkasan (desktop) | 24 transaksi  •  Keluar Rp 3.750.000  •  Masuk Rp 8.000.000 |
| Ringkasan (mobile) | 24 transaksi  •  Keluar Rp 3.750.000 |
| Kolom tabel | Tanggal, Catatan, Kategori, Jenis, Nominal, Aksi |
| Aksi baris | Edit, Hapus |
| Baris tanpa kategori | Tanpa kategori |
| Paginasi | Menampilkan 1–8 dari 24, Sebelumnya, Berikutnya |
| Baris mobile | `{Kategori}  •  {jam}` di bawah catatan, nominal di kanan. Grup per hari: `Selasa, 3 Nov` dengan subtotal bersih |
| **(ANOTASI)** desktop | Periode yang dibekukan: tombol Edit dan Hapus diganti ikon kunci, transaksi hanya bisa dilihat. |
| **(ANOTASI)** mobile | Geser ke kiri pada transaksi untuk edit atau hapus |

## 6. Edit transaksi (`15:99`, `15:309`)

| Elemen | Teks |
|---|---|
| Judul | Edit transaksi |
| Tutup | Tutup |
| Toggle jenis (mobile) | Keluar, Masuk |
| Kolom | Nominal, Tanggal, Jam, Kategori, Catatan |
| Contoh isi | Rp  35.000, 3 November 2026 (desktop) atau 3 Nov 2026 (mobile), 12:10 |
| Tombol | Hapus transaksi, Batal (desktop), Simpan perubahan |

## 7. Laporan (`5:233`, `6:143`)

| Elemen | Teks |
|---|---|
| Subjudul (desktop) | Ringkasan pemasukan dan pengeluaran |
| Tab mode | Bulanan, Tahunan |
| Pemilih periode | November 2026 |
| Kartu | Pemasukan, Pengeluaran, Selisih |
| Grafik | Tren 6 bulan, legenda Keluar dan Masuk, sumbu: Jun, Jul, Agu, Sep, Okt, Nov (contoh) |
| Kategori | Kategori terbesar bulan ini (mobile: Kategori terbesar). Baris: `{Kategori}` dan `Rp 1.450.000  •  39%` |
| Rekap bulanan (desktop) | Rekap bulanan. Kolom: Bulan, Pemasukan, Pengeluaran, Selisih, Status. Status: Terbuka, Siap dibekukan, Dibekukan |

## 8. Tutup periode (`2:80`, `15:433`, `15:543`)

| Elemen | Teks |
|---|---|
| Judul halaman | Tutup periode |
| Subjudul | Bekukan bulan yang sudah selesai agar angkanya tidak berubah |
| Pill periode terpilih | Periode terpilih: Oktober 2026 |
| Daftar periode | Judul: Periode. Status: Terbuka, Siap dibekukan, Dibekukan |
| Kartu angka | Pemasukan, Pengeluaran, Selisih |
| Pemeriksaan (judul) | Pemeriksaan sebelum dibekukan |
| Item pemeriksaan | Semua transaksi sudah punya kategori / Total harian cocok dengan ringkasan bulan / Tidak ada transaksi yang menunggu sinkron / Catatan koreksi sudah ditinjau |
| Kotak peringatan | Judul: Setelah dibekukan. Poin: Transaksi di periode ini tidak bisa diedit atau dihapus / Koreksi dicatat sebagai transaksi di bulan berjalan / Buka kembali butuh alasan dan tercatat di audit log |
| Tombol | Bekukan periode, Simpan PDF ke Drive (nonaktif, L-04), Ekspor ke Sheets (nonaktif, L-04) |

### Dialog bekukan (`15:433`)

| Elemen | Teks |
|---|---|
| Judul | Bekukan Oktober 2026? (periode dinamis) |
| Tutup | Tutup |
| Isi | Pastikan angka di bawah sudah benar. Setelah dibekukan, transaksi di periode ini tidak bisa diedit atau dihapus. |
| Kotak centang | Saya sudah memeriksa angka periode ini |
| Tombol | Batal. Teks tombol konfirmasi: verifikasi di frame (lihat BUSINESS-RULES Q-06) |

### Dialog buka kembali (`15:543`)

| Elemen | Teks |
|---|---|
| Judul | Buka kembali September 2026? (periode dinamis) |
| Tutup | Tutup |
| Isi | Transaksi di periode ini bisa diedit lagi. Tindakan ini dicatat di audit log beserta alasannya. |
| Kolom | Alasan (wajib). Placeholder: Contoh: ada struk yang terlewat |
| Tombol | Batal, Buka kembali |
| **(ANOTASI)** | Tombol Buka kembali aktif setelah alasan diisi. |

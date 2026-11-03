# DESIGN-TOKENS — Catatan Kas

Diukur langsung dari file Figma `eBJwrFi4IZ6KjvMv1gSQMz` (halaman "Wireframe", 17 frame). Warna di Figma berupa hex mentah (tidak ada Figma Variables), jadi nama token di bawah adalah nama untuk kode, bukan nama dari Figma.
Pakai nilai persis seperti tertulis. Jangan "memperbaiki" palet atau mengubah ke warna lain.

## 1. Warna

| Token | Hex | Dipakai untuk | Jumlah pemakaian di Figma |
|---|---|---|---|
| `ink` | #1F1F1F | Teks utama, tombol primer, segmen aktif, kotak centang terisi, border tegas | teks 307, fill 64 |
| `sub` | #737373 | Teks sekunder, placeholder, label, titik status | teks 394, fill 11 |
| `line` | #D1D1D1 | Border default, garis pemisah, track progres, penanda ikon | fill 116, stroke 238 |
| `mid` | #E0E0E0 | Item sidebar aktif, chip aktif, baris terpilih | fill 89 |
| `card` | #F5F5F5 | Latar sidebar, latar toggle, strip ringkasan | fill 78 |
| `white` | #FFFFFF | Latar halaman, kartu, teks di atas `ink` | fill 102, teks 27 |

Aturan:
- Tidak ada warna lain. Tidak ada merah atau hijau (BUSINESS-RULES L-01).
- Token tambahan yang disiapkan tetapi bernilai sama: `income` = `ink`, `expense` = `ink`.
- Fill `#000000` (4 kali) muncul sebagai sisa elemen bantu di Figma. Jangan dipakai di kode.

## 2. Garis (stroke)

| Pemakaian | Tebal | Warna |
|---|---|---|
| Kartu, input, chip, pill, tombol sekunder, pemisah (default) | 1 px | `line` |
| Penekanan | 1 px | `ink` |
| Kartu Catat cepat (kartu utama) | 2 px | `ink` |

## 3. Tipografi

Font: **Inter**. Ganti font bawaan starter kit menjadi Inter. Bobot yang dipakai: Regular, Medium, Semi Bold.

| Ukuran (px) | Bobot yang ada | Pemakaian tipikal |
|---|---|---|
| 11 | Regular, Semi Bold | label bottom nav mobile |
| 12 | Regular, Medium | petunjuk kecil, label total mobile |
| 13 | Regular, Medium | label kartu, isi chip dan pill, teks sekunder |
| 14 | Regular, Medium | teks isi, baris transaksi, tombol |
| 15 | Medium | judul kartu atau bagian |
| 16 | Medium | tombol Simpan mobile |
| 18 | Semi Bold | nama aplikasi di sidebar |
| 20 | Regular, Medium, Semi Bold | judul halaman mobile, awalan "Rp" di input |
| 24 | Semi Bold | judul halaman desktop dan angka total di kartu |
| 28 | Medium | angka nominal di input desktop |
| 44 | Semi Bold | angka nominal di layar mobile |

Jika pemakaian di atas tidak jelas untuk suatu elemen, baca ukuran dari frame lewat Figma MCP. Jangan menebak.

## 4. Radius

| Radius (px) | Pemakaian |
|---|---|
| 100 | pill dan chip |
| 12 | kartu |
| 8 | input, tombol, item sidebar, wadah toggle |
| 6 | segmen toggle |
| 4 | kotak centang, penanda ikon, progres |
| 10 | tombol Simpan mobile |
| 24 | sudut frame mobile (hanya bingkai desain, bukan UI) |
| 2, 3, 16 | ada di frame hasil iterasi lain. Baca dari Figma saat dibutuhkan |

## 5. Spasi (gap dan padding)

Skala yang dipakai di Figma (px): 0, 2, 4, 6, 8, 10, 12, 14, 16, 20, 24.

| Konteks | Nilai |
|---|---|
| Frame desktop | 1440 × 900 |
| Frame mobile | 390 × 844 |
| Lebar sidebar desktop | 220 |
| Padding area utama desktop | 32 |
| Jarak antar bagian desktop | 24 |
| Padding area utama mobile | 16 |
| Jarak antar bagian mobile | 12 |
| Jarak antar kartu dalam satu baris | 16 |
| Jarak antar item sidebar | 6 |

## 6. Cuplikan tema (Tailwind 4 dan shadcn)

Sesuaikan dengan file CSS yang dibuat starter kit. Ganti nilai bawaannya dengan hex di atas (jangan campur dengan oklch bawaan).

```css
@theme {
  --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;

  --color-ink: #1F1F1F;
  --color-sub: #737373;
  --color-line: #D1D1D1;
  --color-mid: #E0E0E0;
  --color-card: #F5F5F5;
  --color-white: #FFFFFF;

  --color-income: #1F1F1F;
  --color-expense: #1F1F1F;
}
```

Pemetaan variabel shadcn (nama bisa sedikit berbeda di versi yang terpasang, cek file bawaan):

| Variabel shadcn | Nilai |
|---|---|
| `--background` | #FFFFFF |
| `--foreground` | #1F1F1F |
| `--card` | #FFFFFF |
| `--card-foreground` | #1F1F1F |
| `--primary` | #1F1F1F |
| `--primary-foreground` | #FFFFFF |
| `--secondary` | #F5F5F5 |
| `--muted` | #F5F5F5 |
| `--muted-foreground` | #737373 |
| `--accent` | #E0E0E0 |
| `--border` | #D1D1D1 |
| `--input` | #D1D1D1 |
| `--ring` | #1F1F1F |
| `--destructive` | #1F1F1F (monokrom, lihat L-01) |

## 7. Ikon

Wireframe memakai kotak abu-abu sebagai penanda ikon (16 px di sidebar, 22 px di bottom nav mobile). Pakai `lucide-react` dengan ukuran yang sama. Pilihan ikon per menu belum diputuskan di desain: jangan mengarang makna, pilih yang netral dan catat di laporan tugas.

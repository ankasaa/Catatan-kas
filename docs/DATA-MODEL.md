# DATA-MODEL — Catatan Kas

Database: PostgreSQL. Semua tabel data pengguna punya `user_id` dan di-scope ke pengguna yang login (lihat `AGENTS.md` bagian 7).
Uang adalah `bigint` rupiah. Waktu disimpan UTC (`timestamptz`).

## Tabel

### users
Dari starter kit, disesuaikan untuk login Google saja.

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| name | string | dari Google |
| email | string unique | dari Google |
| google_id | string unique | dari Socialite |
| avatar_url | string nullable | |
| timezone | string | diisi dari `APP_TIMEZONE` saat pengguna dibuat (L-12) |
| password | nullable atau dihapus | tidak dipakai. Penghapusan dilakukan di commit terpisah |
| created_at, updated_at | timestamptz | |

### categories

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| user_id | FK users, cascade | |
| name | string | Makan, Transport, Belanja, Tagihan, Lainnya |
| sort_order | smallint | urutan tetap sesuai K-01 |
| created_at, updated_at | timestamptz | |

Unique: `(user_id, name)`. Diisi saat login pertama (K-02).

### transactions

| Kolom | Tipe | Catatan |
|---|---|---|
| id | uuid PK | dibuat di klien (T-06) |
| user_id | FK users, cascade | |
| type | string | `income` atau `expense` (CHECK) |
| amount | bigint | CHECK `amount > 0` |
| category_id | FK categories nullable | `null` = "Tanpa kategori" |
| note | string(255) nullable | |
| occurred_at | timestamptz | tanggal dan jam transaksi (UTC) |
| period | char(7) | `YYYY-MM` menurut zona waktu pengguna saat disimpan. Diturunkan dari `occurred_at`, dihitung ulang saat edit |
| created_at, updated_at | timestamptz | |
| deleted_at | timestamptz nullable | soft delete (T-09) |

Indeks: `(user_id, occurred_at)`, `(user_id, period)`, `(user_id, type)`.

### periods
Baris dibuat saat pertama kali periode dibekukan.

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| user_id | FK users, cascade | |
| period | char(7) | `YYYY-MM` |
| status | string | `open` atau `frozen` (CHECK) |
| total_income | bigint nullable | snapshot (P-08) |
| total_expense | bigint nullable | snapshot |
| net | bigint nullable | snapshot |
| tx_count | integer nullable | snapshot |
| category_totals | jsonb nullable | snapshot: total per kategori dan "tanpa kategori" |
| frozen_at | timestamptz nullable | |
| frozen_by | FK users nullable | |
| created_at, updated_at | timestamptz | |

Unique: `(user_id, period)`.
Periode tanpa baris dianggap `open`. Status tampilan "Siap dibekukan" diturunkan: bulan sudah lewat dan belum beku (P-02).

### audit_logs

| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| user_id | FK users | pelaku |
| action | string | `period.freeze` atau `period.reopen` (L-13) |
| subject_type | string | `period` |
| subject_id | bigint | id baris `periods` |
| reason | text nullable | wajib untuk `period.reopen` (R-01) |
| meta | jsonb nullable | untuk reopen: snapshot lama (R-03) |
| created_at | timestamptz | |

Indeks: `(user_id, created_at)`.

## Relasi

- users 1—N categories, transactions, periods, audit_logs
- categories 1—N transactions (opsional)
- periods dirujuk oleh audit_logs lewat `subject_id`

## Catatan implementasi

- Penentuan "hari ini" dan `period` memakai `users.timezone`, bukan zona waktu server.
- Total harian dan bulanan dihitung dengan query agregat pada `transactions` (tanpa `deleted_at`). Laporan untuk periode beku membaca snapshot di `periods` (P-09).
- Tidak ada tabel antrean offline di server. Antrean ada di IndexedDB klien (O-01).
- Tabel bawaan starter kit yang tidak dipakai (misalnya reset password) dibiarkan sampai ada keputusan terpisah. Jangan menghapus migrasi bawaan tanpa alasan tertulis.

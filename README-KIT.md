# Dev kit Catatan Kas

Letakkan di akar repo proyek:

```
catatan-kas/
├── AGENTS.md
├── opencode.json        (gabungkan dengan punyamu, lihat catatan)
└── docs/
    ├── PRD.md
    ├── BUSINESS-RULES.md
    ├── DATA-MODEL.md
    ├── DESIGN-TOKENS.md
    ├── FRAME-MAP.md
    ├── UI-COPY.md
    └── BUILD-PLAN.md
```

Catatan:

1. `opencode.json`: kamu sudah punya entri `figma-desktop` yang berhasil. Pertahankan punyamu dan salin hanya blok `instructions` serta `laravel-boost`. Blok `laravel-boost` sengaja `enabled: false` sampai paket Laravel Boost terpasang (Irisan 0). Jika OpenCode menolak field `instructions`, hapus field itu: `AGENTS.md` sudah merujuk semua file docs.
2. Isi file dibaca dari file Figma `eBJwrFi4IZ6KjvMv1gSQMz` per sesi ini (17 frame). Jika frame berubah, perbarui `docs/FRAME-MAP.md`, `docs/UI-COPY.md`, dan `docs/DESIGN-TOKENS.md`.
3. Keputusan terkunci (L-xx) adalah default yang saya tetapkan. Ubah di `docs/BUSINESS-RULES.md` bagian 11 bila tidak setuju.
4. Keputusan terbuka (Q-xx) di bagian 12 harus kamu jawab sebelum irisan terkait dikerjakan.
5. Mulai dari prompt pembuka di akhir `docs/BUILD-PLAN.md`.

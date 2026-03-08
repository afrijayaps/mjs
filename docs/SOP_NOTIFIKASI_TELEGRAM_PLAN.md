# SOP Notifikasi Telegram Penyelesaian Plan Tugas

## Tujuan
Memastikan setiap tugas yang selesai atau gagal memiliki notifikasi resmi ke Telegram untuk audit operasional.

## Scope
- Berlaku untuk operator/agent internal.
- Status yang wajib dinotifikasi hanya `done` dan `failed`.
- Mekanisme notifikasi menggunakan command manual `plan:notify`.

## Prasyarat
- Variabel `.env` sudah terisi:
  - `TELEGRAM_NOTIFY_ENABLED=true`
  - `TELEGRAM_BOT_TOKEN=<bot_token>`
  - `TELEGRAM_CHAT_ID=<chat_id>`
  - `TELEGRAM_PARSE_MODE=Markdown`
  - `TELEGRAM_API_BASE_URL=https://api.telegram.org`
- Cache config sudah sesuai (jika produksi): jalankan `php artisan config:cache` setelah update `.env`.

## Waktu Wajib Menjalankan Command
- Setelah plan tugas dinyatakan selesai (`done`).
- Saat plan tugas dihentikan karena error/failure (`failed`).
- Command dijalankan sebagai langkah penutupan wajib, sebelum handover/status report final.

## Template Command Operasional
### Status Done
```bash
php artisan plan:notify done \
  --title="Implementasi Master Plasma" \
  --summary="CRUD, validasi, dan test lulus" \
  --ref="PR#123 / commit abcdef" \
  --actor="operator-a"
```

### Status Failed
```bash
php artisan plan:notify failed \
  --title="Implementasi Kontrak" \
  --summary="Migrasi gagal karena FK mismatch" \
  --ref="LOG-2026-03-08-001" \
  --actor="operator-a"
```

## Format Pesan
Command akan mengirim pesan ringkas berisi:
- Header status (`✅ PLAN DONE` atau `❌ PLAN FAILED`)
- `Title`
- `Actor`
- `Summary`
- Waktu UTC
- `Reference`

## Exit Code
- `0`: notifikasi sukses terkirim atau notifikasi sedang nonaktif.
- `1`: konfigurasi tidak valid, request ditolak Telegram, atau gagal jaringan/API.

## Checklist Penutupan Tugas (Wajib)
1. Pastikan status akhir tugas (`done` atau `failed`) sudah jelas.
2. Siapkan `title`, `summary`, dan `ref` yang ringkas serta bisa ditelusuri.
3. Jalankan `php artisan plan:notify ...` sesuai status.
4. Verifikasi pesan masuk ke chat Telegram target.
5. Simpan referensi hasil notifikasi pada catatan tugas/handover.

## Troubleshooting Cepat
### Token invalid / unauthorized
- Gejala: respon `401` atau `Unauthorized`.
- Tindakan:
  - pastikan `TELEGRAM_BOT_TOKEN` benar,
  - cek token tidak ada spasi,
  - regenerate token bot jika perlu.

### Chat ID salah / chat not found
- Gejala: respon `400` dengan deskripsi `chat not found`.
- Tindakan:
  - pastikan `TELEGRAM_CHAT_ID` benar,
  - pastikan bot sudah masuk ke chat/channel target,
  - jika channel private, pastikan bot punya izin kirim pesan.

### API timeout / network fail
- Gejala: command gagal dengan pesan timeout atau connection error.
- Tindakan:
  - cek koneksi keluar server ke `api.telegram.org`,
  - ulangi command setelah koneksi stabil,
  - cek firewall/DNS jika berulang.

# Sistem Manajemen Perubahan

Dokumen ini mendeskripsikan prosedur standar dan alat bantu untuk memastikan konsistensi data dan kode di seluruh proyek ketika terjadi perubahan.

## 1. Pelacakan Dependensi Otomatis
- Gunakan perintah: `php artisan change:analyze --paths=path/yang/diubah --symbols=NamaKelas --tag="deskripsi" --save`
- Sistem akan memindai direktori `app/`, `routes/`, `resources/views/`, `config/`, `database/migrations/`, `tests/`, dan `docs/` untuk menemukan referensi terkait.
- Hasil pemindaian disimpan di `storage/app/change-management/<timestamp>_<tag>/` berisi `impact.json` dan `checklist.md`.

## 2. Checklist Verifikasi
Checklist otomatis dihasilkan di `checklist.md`, meliputi:
- Semua file/modul yang terpengaruh
- Dokumentasi terkait
- Test case yang perlu diperbarui
- Konfigurasi dependen (kunci di `config()`/`env()`)

Tambahkan catatan manual bila ada dampak bisnis/UX, migrasi data, atau integrasi pihak ketiga.

## 3. Prosedur Standar
1. Validasi perubahan di environment development:
   - Jalankan `composer test` atau `php artisan test`
   - Build front-end jika ada: `npm run build`
   - Terapkan migrasi bila perlu: `php artisan migrate`
2. Regression testing menyeluruh:
   - Gunakan `composer cm:test:regression` untuk menjalankan seluruh test suite
3. Backward compatibility:
   - Pastikan kontrak publik (route, API, event, interface) tidak rusak
   - Tambahkan adapter atau fallback di service/config jika diperlukan
4. Dokumentasi bersamaan dengan perubahan kode:
   - Perbarui `README.md`, file di `docs/`, dan `CHANGELOG.md`
   - Lampirkan tautan ke `impact.json` dan `checklist.md`

## 4. Sistem Notifikasi
- Notifikasi dikirim ke log aplikasi dan Slack (jika `CM_SLACK_WEBHOOK_URL` diset di `.env`).
- Format notifikasi menyertakan jumlah file terdampak, modul yang terlibat, dan kunci konfigurasi terkait.

## 5. Cara Pakai Cepat
- Analisis dampak: `composer cm:analyze` (atau manual via Artisan)
- Verifikasi + test: `composer cm:verify`
- Jalankan regresi: `composer cm:test:regression`

---
Dokumen ini dikelola oleh tim dan diperbarui bersamaan dengan perubahan kode.


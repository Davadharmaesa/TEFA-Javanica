# Laporan Pengujian End-to-End (E2E) - TEFA Javanica

- **Tanggal Eksekusi:** 17 Desember 2026
- **Lingkungan Uji:** Lokal Docker (`http://localhost:8000`)
- **Alat Uji:** Playwright (`@playwright/test@1.52.0`), Chromium Headless (`1280x800`)
- **File Skenario:** `tests/e2e/tefa-e2e.spec.js`
- **Laporan HTML Interaktif:** `playwright-report/index.html` (`npx playwright show-report`)
- **Hasil Ringkas:** **4 Passed**, **1 Failed** (Total durasi: `36.6s`)

---

## Ringkasan Skenario & Hasil

| ID Uji | Skenario | Requirement | Durasi | Status | Keterangan |
| :--- | :--- | :---: | :---: | :---: | :--- |
| **E2E-01** | Autentikasi negatif & positif PIC + Logout | FR01 | 5.8s | **PASS** | Pesan error `"Email atau Password Salah!"` tampil saat kredensial salah; login PIC redirect ke `/dashboard`; menu PIC muncul; logout menutup sesi `/dashboard`. |
| **E2E-02** | Kontrol akses RBAC Operator vs PIC | NR02 | 5.2s | **PASS** | Sidebar Operator menyembunyikan menu `/hpp-calculator` dan `/users`; akses paksa mengembalikan HTTP `403`; `/production` tetap mengembalikan HTTP `200`. |
| **E2E-03** | Render seluruh 9 rute PIC tanpa error server/JS | FR01–FR16 | 8.5s | **FAIL** | Seluruh 9 rute (`/dashboard`, `/production`, `/inventory`, `/log-kerja`, `/hpp-calculator`, `/master`, `/sales`, `/reports`, `/users`) merespons HTTP `200`, namun terdeteksi 14 *uncaught JS runtime errors* di sisi client (AlpineJS). |
| **E2E-04** | Penerimaan & penghapusan stok Green Bean di Gudang | FR04 | 7.7s | **PASS** | Tambah stok `5 Kg` dengan total harga `500.000` menampilkan kalkulasi live `Rp 100.000/Kg`, tersimpan ke DB, lalu terhapus kembali saat cleanup. |
| **E2E-05** | Render Kalkulator HPP, Filter Laporan Keuangan & Search API | FR07, FR15 | 5.0s | **PASS** | Halaman `/hpp-calculator` termuat; tab Laporan Arus Kas & Laba Rugi beserta filter `/reports` berjalan; `/internal-api/search?q=Arabika` merespons HTTP `200` dengan hasil non-kosong. |

---

## Temuan Bug / Defect dari E2E-03

Meskipun seluruh halaman merespons HTTP `200`, Playwright mendeteksi *runtime exception* JavaScript (AlpineJS) saat halaman dirender:

1. **Modul Produksi / Roasting (`resources/views/production.blade.php`):**
   - `barPctAwal is not defined`
   - `shrinkageAwal is not defined`
   - `shrinkageRoasting is not defined`
   - `Cannot read properties of null (reading 'waktu_development')`
   - `Cannot read properties of null (reading 'suhu')`
2. **Modul Kalkulator HPP (`resources/views/hpp/index.blade.php`):**
   - `Unexpected end of JSON input` (terjadi 9 kali saat `JSON.parse(form.selectedBatch)` dievaluasi sebelum user memilih batch).

Bukti visual screenshot dan trace kegagalan tersimpan otomatis di `test-results/` dan dapat dibuka lewat `npx playwright show-report`.
